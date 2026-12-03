<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ItemDisposal;
use App\Models\LossAnalytic;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DisposalAnalyticsService
{
    public function getTopLostCategories(): Collection
    {
        // dipanggil AnalyticsDisposalController@index -> ambil ranking kategori dari Model Category.php
        $categories = Category::orderByDesc('lost_count')->get();
        $totalLost = max(1, $categories->sum('lost_count'));

        return $categories->map(function (Category $category) use ($totalLost) {
            $category->lost_percentage = (int) round(($category->lost_count / $totalLost) * 100);

            return $category;
        });
    }

    public function getHotspotRooms(): Collection
    {
        // dipanggil AnalyticsDisposalController@index -> ambil ranking ruangan rawan dari Model Room.php
        return Room::orderByRaw('(lost_count + found_count) DESC')->get()->map(function (Room $room) {
            $room->total_cases = $room->lost_count + $room->found_count;

            return $room;
        });
    }

    public function getEligibleUnclaimedReports(): Collection
    {
        // dipanggil AnalyticsDisposalController@index -> ambil barang temuan published dari Report.php
        return Report::with(['category', 'room'])
            ->where('type', 'found')
            ->where('status', 'published')
            ->orderBy('report_date')
            ->get();
    }

    public function getDisposalHistory(): Collection
    {
        // dipanggil AnalyticsDisposalController@index -> ambil riwayat penyaluran dari Model ItemDisposal.php
        return ItemDisposal::with(['report.category'])
            ->latest('created_at')
            ->get();
    }

    public function recordDisposal(Report $report, User $admin, array $data): ItemDisposal
    {
        // dipanggil AnalyticsDisposalController@storeDisposal (lolos StoreDisposalRequest.php)
        // simpan ke ItemDisposal.php, update Report.php -> ReportHistory.php -> tambah total_unclaimed di LossAnalytic.php
        if ($report->type !== 'found') {
            throw new InvalidArgumentException('Hanya barang temuan yang dapat disalurkan atau dimusnahkan.');
        }

        if ($report->disposal()->exists()) {
            throw new InvalidArgumentException('Barang ini sudah memiliki catatan penyaluran atau pemusnahan.');
        }

        return DB::transaction(function () use ($report, $admin, $data) {
            $disposal = ItemDisposal::create([
                'report_id' => $report->id,
                'action_type' => $data['action_type'],
                'recipient_or_destination' => $data['recipient_or_destination'],
                'notes' => $data['notes'] ?? null,
            ]);

            $oldStatus = $report->status;
            $newReportStatus = $data['action_type'] === 'dibuang' ? 'disposed' : 'donated';

            $report->update(['status' => $newReportStatus]);

            ReportHistory::create([
                'report_id' => $report->id,
                'changed_by_user_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => $newReportStatus,
                'note' => "Barang tak bertuan diproses ({$data['action_type']}) ke {$data['recipient_or_destination']}.",
            ]);

            if ($report->room_id) {
                $period = now()->format('Y-m');
                $analytic = LossAnalytic::firstOrCreate(
                    [
                        'category_id' => $report->category_id,
                        'room_id' => $report->room_id,
                        'period_month' => $period,
                    ],
                    ['total_lost' => 0, 'total_found' => 0, 'total_unclaimed' => 0]
                );
                $analytic->increment('total_unclaimed');
            }

            return $disposal;
        });
    }
}
