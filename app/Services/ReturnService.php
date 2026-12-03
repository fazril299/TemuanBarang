<?php

namespace App\Services;

use App\Models\Claim;
use App\Models\ClaimHistory;
use App\Models\ItemReturn;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ReturnService
{
    public function recordHandover(Claim $claim, User $admin, array $data): ItemReturn
    {
        // dipanggil DashboardController@recordReturn (lolos StoreReturnRequest.php) & recordDirectHandover di bawah
        if ($claim->status !== 'approved') {
            throw new InvalidArgumentException('Serah terima hanya dapat dicatat untuk klaim yang berstatus approved.');
        }

        if ($claim->itemReturn()->exists()) {
            throw new InvalidArgumentException('Klaim ini sudah memiliki berita acara serah terima.');
        }

        return DB::transaction(function () use ($claim, $admin, $data) {
            // simpan berita acara serah terima ke Model ItemReturn.php (table returns)
            $itemReturn = ItemReturn::create([
                'claim_id' => $claim->id,
                'returned_by_user_id' => $data['returned_by_user_id'] ?? $admin->id,
                'received_by_user_id' => $data['received_by_user_id'] ?? $claim->user_id,
                'return_date' => $data['return_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            // ubah status barang di Report.php jadi 'returned' + catat ke ReportHistory.php
            $report = $claim->report->loadMissing('linkedLostReport');
            $oldReportStatus = $report->status;
            $report->update(['status' => 'returned']);

            ReportHistory::create([
                'report_id' => $report->id,
                'changed_by_user_id' => $admin->id,
                'old_status' => $oldReportStatus,
                'new_status' => 'returned',
                'note' => 'Barang fisik telah diserahkan kembali kepada pemilik sah oleh Admin BK.',
            ]);

            if ($report->linkedLostReport && $report->linkedLostReport->status !== 'returned') {
                $lostReport = $report->linkedLostReport;
                $oldLostStatus = $lostReport->status;
                $lostReport->update(['status' => 'returned']);

                ReportHistory::create([
                    'report_id' => $lostReport->id,
                    'changed_by_user_id' => $admin->id,
                    'old_status' => $oldLostStatus,
                    'new_status' => 'returned',
                    'note' => 'Barang telah diambil dan diserahterimakan oleh Admin BK kepada pemilik sah.',
                ]);
            }

            // Tutup / tolak otomatis klaim saingan lainnya yang masih pending
            $competingClaims = Claim::where('report_id', $report->id)
                ->where('id', '!=', $claim->id)
                ->where('status', 'pending')
                ->get();

            foreach ($competingClaims as $competing) {
                $competing->update(['status' => 'rejected']);

                ClaimHistory::create([
                    'claim_id' => $competing->id,
                    'changed_by_user_id' => $admin->id,
                    'old_status' => 'pending',
                    'new_status' => 'rejected',
                    'note' => 'Ditutup otomatis karena barang telah diserahterimakan ke pemilik terverifikasi.',
                ]);
            }

            return $itemReturn;
        });
    }

    public function recordDirectHandover(Report $report, User $admin, User $receiver, array $data): ItemReturn
    {
        // dipanggil DashboardController@recordDirectReturn (ambil barang langsung via NIS di Ruang BK)
        if ($report->type !== 'found') {
            throw new InvalidArgumentException('Serah terima langsung hanya untuk laporan barang temuan.');
        }

        if (! in_array($report->status, ['published', 'claimed'], true)) {
            throw new InvalidArgumentException('Barang ini sudah diproses atau tidak tersedia untuk serah terima.');
        }

        $report->loadMissing('linkedLostReport');

        if ($report->linkedLostReport && $receiver->id !== $report->linkedLostReport->user_id) {
            throw new InvalidArgumentException('Barang ini terhubung dengan laporan kehilangan pemilik asal sehingga hanya boleh diserahkan ke pemilik asal tersebut.');
        }

        return DB::transaction(function () use ($report, $admin, $receiver, $data) {
            $claim = Claim::create([
                'report_id' => $report->id,
                'user_id' => $receiver->id,
                'ownership_description' => 'Verifikasi langsung oleh Admin BK di lokasi pengambilan (NIS: '.($receiver->nis ?: '-').').',
                'proof_description' => $data['notes'] ?? 'Pengambilan langsung di Ruang Admin BK.',
                'status' => 'approved',
            ]);

            ClaimHistory::create([
                'claim_id' => $claim->id,
                'changed_by_user_id' => $admin->id,
                'old_status' => null,
                'new_status' => 'approved',
                'note' => 'Klaim & pengambilan diverifikasi langsung oleh Admin BK untuk NIS '.($receiver->nis ?: '-').'.',
            ]);

            return $this->recordHandover($claim, $admin, [
                'return_date' => $data['return_date'],
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}
