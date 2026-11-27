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

/**
 * Menangani Analitik Hotspot (Barang Paling Sering Hilang & Ruangan Rawan)
 * serta pengelolaan Barang Tak Bertuan yang Disalurkan / Didonasikan / Dibuang (ItemDisposals).
 */
class DisposalAnalyticsService
{
    /**
     * Mengambil ranking jenis barang yang paling sering hilang beserta persentasenya.
     */
    public function getTopLostCategories(): Collection
    {
        $categories = Category::orderByDesc('lost_count')->get();
        $totalLost = max(1, $categories->sum('lost_count'));

        return $categories->map(function (Category $category) use ($totalLost) {
            $category->lost_percentage = (int) round(($category->lost_count / $totalLost) * 100);

            return $category;
        });
    }

    /**
     * Mengambil ranking ruangan yang paling sering terjadi kehilangan maupun temuan.
     */
    public function getHotspotRooms(): Collection
    {
        return Room::orderByRaw('(lost_count + found_count) DESC')->get()->map(function (Room $room) {
            $room->total_cases = $room->lost_count + $room->found_count;

            return $room;
        });
    }

    /**
     * Mengambil daftar barang temuan aktif yang memenuhi kriteria untuk disalurkan / didonasikan.
     */
    public function getEligibleUnclaimedReports(): Collection
    {
        return Report::with(['category', 'room'])
            ->where('type', 'found')
            ->where('status', 'published')
            ->orderBy('report_date')
            ->get();
    }

    /**
     * Mengambil riwayat barang yang telah disalurkan, didonasikan, atau dibuang.
     */
    public function getDisposalHistory(): Collection
    {
        return ItemDisposal::with(['report.category'])
            ->latest('created_at')
            ->get();
    }

    /**
     * Mengeksekusi penyaluran/donasi/pemusnahan barang tak bertuan dan memperbarui analitik.
     */
    public function recordDisposal(Report $report, User $admin, array $data): ItemDisposal
    {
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
