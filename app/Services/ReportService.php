<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\ReportPhoto;
use App\Models\Room;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReportService
{
    public function getHomeStatistics(): array
    {
        // dipanggil HomeController@index -> itung 4 angka ringkasan dari Model Report.php & Claim.php
        return [
            'active_reports' => Report::whereIn('status', ['published', 'claimed'])->count(),
            'secured_found' => Report::where('type', 'found')->whereIn('status', ['published', 'claimed'])->count(),
            'returned_count' => Report::where('status', 'returned')->count(),
            'pending_claims' => Claim::where('status', 'pending')->count(),
        ];
    }

    public function searchPublicReports(array $filters = [], int $perPage = 9): LengthAwarePaginator
    {
        // dipanggil HomeController@index & ReportController@index -> ambil laporan dari Report.php + relasinya
        return Report::with(['category', 'room', 'primaryPhoto', 'photos', 'user'])
            ->whereIn('status', ['published', 'claimed', 'returned'])
            ->when(! empty($filters['type']), fn ($q) => $q->where('type', $filters['type']))
            ->when(! empty($filters['category_id']), fn ($q) => $q->where('category_id', $filters['category_id']))
            ->when(! empty($filters['room_id']), fn ($q) => $q->where('room_id', $filters['room_id']))
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['q']), function ($q) use ($filters) {
                $keyword = '%'.$filters['q'].'%';
                $q->where(fn ($sub) => $sub
                    ->where('item_name', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhere('location', 'like', $keyword)
                );
            })
            ->latest('report_date')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createReport(User $user, array $data, array $photos = []): Report
    {
        // dipanggil ReportController@store (lolos StoreReportRequest.php) -> dibungkus DB::transaction biar aman semua
        return DB::transaction(function () use ($user, $data, $photos) {
            // cek role di User.php: admin langsung published, siswa jadi pending dulu
            $initialStatus = $user->isAdmin() ? 'published' : 'pending';

            // kalo buat temuan dari laporan hilang, cari laporan hilang asalnya pake unique_code
            $linkedLostReport = null;
            if (! empty($data['linked_report_code']) && $data['type'] === 'found') {
                $linkedLostReport = Report::where('unique_code', $data['linked_report_code'])
                    ->where('type', 'lost')
                    ->first();
            }

            // simpan ke table reports lewat Model Report.php (otomatis dapet UUID unique_code)
            $report = Report::create([
                'linked_report_id' => $linkedLostReport?->id,
                'user_id' => $user->id,
                'category_id' => $data['category_id'],
                'room_id' => $data['room_id'] ?? null,
                'type' => $data['type'],
                'item_name' => $data['item_name'],
                'description' => $data['description'] ?? null,
                'location' => $data['location'],
                'report_date' => $data['report_date'],
                'storage_location' => $data['type'] === 'found' ? ($data['storage_location'] ?? null) : null,
                'status' => $initialStatus,
            ]);

            // simpan foto ke Model ReportPhoto.php & tambah counter ke Category.php + Room.php
            $this->storeReportPhotos($report, $photos, (int) ($data['primary_photo_index'] ?? 0));
            $this->recordCategoryAndRoomMetrics($report);

            // catat log status awal ke Model ReportHistory.php
            ReportHistory::create([
                'report_id' => $report->id,
                'changed_by_user_id' => $user->id,
                'old_status' => null,
                'new_status' => $initialStatus,
                'note' => $user->isAdmin()
                    ? 'Laporan dibuat oleh Admin dan langsung diterbitkan.'
                    : 'Laporan baru dikirim, menunggu verifikasi Admin.',
            ]);

            if ($linkedLostReport) {
                ReportHistory::create([
                    'report_id' => $linkedLostReport->id,
                    'changed_by_user_id' => $user->id,
                    'old_status' => $linkedLostReport->status,
                    'new_status' => $linkedLostReport->status,
                    'note' => "Dilaporkan ditemukan oleh {$user->name} (NIS: ".($user->nis ?: '-').') melalui laporan temuan #REP-'.str_pad((string) $report->id, 4, '0', STR_PAD_LEFT).'.',
                ]);
            }

            return $report;
        });
    }

    public function updateStatus(Report $report, User $admin, string $newStatus, ?string $note = null): Report
    {
        // dipanggil DashboardController@verifyReport -> update status di Report.php + catat ke ReportHistory.php
        return DB::transaction(function () use ($report, $admin, $newStatus, $note) {
            $oldStatus = $report->status;

            $report->update(['status' => $newStatus]);

            ReportHistory::create([
                'report_id' => $report->id,
                'changed_by_user_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $note ?? "Status diubah menjadi {$newStatus}.",
            ]);

            return $report->fresh();
        });
    }

    public function updateReport(Report $report, User $actor, array $data): Report
    {
        // dipanggil ReportController@update (lolos UpdateReportRequest.php) -> update Report.php + catat ke ReportHistory.php
        return DB::transaction(function () use ($report, $actor, $data) {
            $report->update([
                'category_id' => $data['category_id'],
                'room_id' => $data['room_id'] ?? null,
                'item_name' => $data['item_name'],
                'location' => $data['location'],
                'report_date' => $data['report_date'],
                'storage_location' => $report->type === 'found' ? ($data['storage_location'] ?? null) : null,
                'description' => $data['description'] ?? null,
            ]);

            ReportHistory::create([
                'report_id' => $report->id,
                'changed_by_user_id' => $actor->id,
                'old_status' => $report->status,
                'new_status' => $report->status,
                'note' => 'Detail informasi laporan diperbarui oleh '.$actor->name.'.',
            ]);

            return $report->fresh();
        });
    }

    public function deleteReport(Report $report): void
    {
        // dipanggil ReportController@destroy -> hapus foto di storage, kurangi counter Category/Room, lalu hapus Report.php
        DB::transaction(function () use ($report) {
            foreach ($report->photos as $photo) {
                if (! str_starts_with($photo->photo_path, 'http')) {
                    $relative = str_replace('storage/', '', $photo->photo_path);
                    Storage::disk('public')->delete($relative);
                }
            }

            $column = $report->type === 'lost' ? 'lost_count' : 'found_count';
            Category::where('id', $report->category_id)->where($column, '>', 0)->decrement($column);
            if ($report->room_id) {
                Room::where('id', $report->room_id)->where($column, '>', 0)->decrement($column);
            }

            $report->delete();
        });
    }

    public function findSmartMatches(Report $report, int $limit = 3): Collection
    {
        // dipanggil ReportController@show -> cari laporan lawan (lost <-> found) di Model Report.php & hitung skor miripnya
        $oppositeType = $report->type === 'lost' ? 'found' : 'lost';
        $keywords = collect(explode(' ', strtolower($report->item_name)))
            ->filter(fn ($w) => strlen($w) >= 3)
            ->values();

        $candidates = Report::with(['category', 'room', 'primaryPhoto'])
            ->where('type', $oppositeType)
            ->whereIn('status', ['published', 'claimed'])
            ->where('id', '!=', $report->id)
            ->where('category_id', $report->category_id)
            ->get();

        return $candidates->map(function (Report $candidate) use ($report, $keywords) {
            $score = 40; // Bobot dasar karena kategori sama

            if ($report->room_id && $candidate->room_id === $report->room_id) {
                $score += 25;
            }

            $candidateText = strtolower($candidate->item_name.' '.$candidate->description);
            $matchedWords = $keywords->filter(fn ($word) => str_contains($candidateText, $word))->count();
            $score += min(30, $matchedWords * 12);

            $daysDiff = abs($report->report_date->diffInDays($candidate->report_date));
            if ($daysDiff <= 3) {
                $score += 5;
            }

            $candidate->match_score = min(99, $score);

            return $candidate;
        })
            ->sortByDesc('match_score')
            ->take($limit)
            ->values();
    }

    /**
     * Menyimpan multi-foto barang ke storage publik dan tabel report_photos.
     *
     * @param  array<int, UploadedFile>  $photos
     */
    private function storeReportPhotos(Report $report, array $photos, int $primaryIndex): void
    {
        if (empty($photos)) {
            return;
        }

        foreach (array_values($photos) as $index => $photo) {
            $path = $photo->store('reports/'.$report->id, 'public');

            ReportPhoto::create([
                'report_id' => $report->id,
                'photo_path' => 'storage/'.$path,
                'is_primary' => $index === $primaryIndex,
            ]);
        }
    }

    /**
     * Menambahkan counter agregat statistik di tabel categories dan rooms.
     */
    private function recordCategoryAndRoomMetrics(Report $report): void
    {
        $column = $report->type === 'lost' ? 'lost_count' : 'found_count';

        Category::where('id', $report->category_id)->increment($column);

        if ($report->room_id) {
            Room::where('id', $report->room_id)->increment($column);
        }
    }
}
