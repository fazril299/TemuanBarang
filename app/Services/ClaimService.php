<?php

namespace App\Services;

use App\Models\Claim;
use App\Models\ClaimHistory;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ClaimService
{
    public function submitClaim(Report $report, User $user, array $data, ?UploadedFile $proofPhoto = null): Claim
    {
        // dipanggil ClaimController@store (lolos StoreClaimRequest.php)
        if ($report->type !== 'found') {
            throw new InvalidArgumentException('Klaim hanya dapat diajukan pada laporan barang temuan.');
        }

        if (! in_array($report->status, ['published', 'claimed'], true)) {
            throw new InvalidArgumentException('Barang ini sudah tidak tersedia untuk diklaim.');
        }

        // gaboleh klaim barang temuannya sendiri
        if ($user->id === $report->user_id) {
            throw new InvalidArgumentException('Anda tidak dapat mengeklaim barang temuan yang Anda laporkan sendiri.');
        }

        // cek relasi linkedLostReport() di Report.php -> kalo nyambung ke laporan hilang asal, cuma pemilik asalnya yg boleh klaim
        $report->loadMissing('linkedLostReport');

        if ($report->linkedLostReport && $user->id !== $report->linkedLostReport->user_id) {
            throw new InvalidArgumentException('Barang temuan ini terhubung dengan laporan kehilangan milik pemilik asal dan tidak dapat diklaim oleh pengguna lain.');
        }

        return DB::transaction(function () use ($report, $user, $data, $proofPhoto) {
            $photoPath = null;
            if ($proofPhoto) {
                $photoPath = 'storage/'.$proofPhoto->store('claims', 'public');
            }

            // simpan ke Model Claim.php, catat log ke ClaimHistory.php, lalu ubah status Report.php jadi 'claimed'
            $claim = Claim::create([
                'report_id' => $report->id,
                'user_id' => $user->id,
                'ownership_description' => $data['ownership_description'],
                'proof_description' => $data['proof_description'] ?? null,
                'proof_photo' => $photoPath,
                'status' => 'pending',
            ]);

            ClaimHistory::create([
                'claim_id' => $claim->id,
                'changed_by_user_id' => $user->id,
                'old_status' => null,
                'new_status' => 'pending',
                'note' => 'Klaim baru diajukan oleh pemilik.',
            ]);

            if ($report->status === 'published') {
                $report->update(['status' => 'claimed']);

                ReportHistory::create([
                    'report_id' => $report->id,
                    'changed_by_user_id' => $user->id,
                    'old_status' => 'published',
                    'new_status' => 'claimed',
                    'note' => 'Terdapat pengajuan klaim baru yang sedang diperiksa Admin.',
                ]);
            }

            return $claim;
        });
    }

    public function reviewClaim(Claim $claim, User $admin, string $decision, ?string $note = null): Claim
    {
        // dipanggil DashboardController@reviewClaim -> ubah status di Claim.php + catat audit ke ClaimHistory.php
        if (! in_array($decision, ['approved', 'rejected'], true)) {
            throw new InvalidArgumentException('Keputusan klaim tidak valid.');
        }

        return DB::transaction(function () use ($claim, $admin, $decision, $note) {
            $oldStatus = $claim->status;

            $claim->update(['status' => $decision]);

            ClaimHistory::create([
                'claim_id' => $claim->id,
                'changed_by_user_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => $decision,
                'note' => $note ?? ($decision === 'approved'
                    ? 'Bukti kepemilikan dinyatakan sah oleh Admin.'
                    : 'Bukti kepemilikan belum sesuai dengan ciri barang.'),
            ]);

            // Jika seluruh klaim untuk barang ini ditolak, kembalikan status report ke published agar terbuka lagi
            if ($decision === 'rejected') {
                $hasActiveClaims = Claim::where('report_id', $claim->report_id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->exists();

                if (! $hasActiveClaims && $claim->report->status === 'claimed') {
                    $claim->report->update(['status' => 'published']);
                    ReportHistory::create([
                        'report_id' => $claim->report_id,
                        'changed_by_user_id' => $admin->id,
                        'old_status' => 'claimed',
                        'new_status' => 'published',
                        'note' => 'Klaim ditolak, barang kembali dibuka untuk pencarian.',
                    ]);
                }
            }

            return $claim->fresh();
        });
    }
}
