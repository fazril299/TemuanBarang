<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    // dipanggil ReportController@show lewat authorize('view', $report)
    public function view(?User $user, Report $report): bool
    {
        // laporan yg udah acc/selain pending bebas diliat publik
        if ($report->status !== 'pending') {
            return true;
        }

        if (! $user) {
            return false;
        }

        // kalo masih pending cuma admin (User@isAdmin) atau si pembuatnya aja yg boleh liat
        return $user->isAdmin() || $user->id === $report->user_id;
    }

    // dipanggil ReportController@edit & @update lewat authorize('update', $report)
    public function update(User $user, Report $report): bool
    {
        // kunci kalo barang udah beres serah terima / disalurkan biar ga bisa diedit lagi
        if (in_array($report->status, ['returned', 'donated', 'disposed'], true)) {
            return false;
        }

        return $user->isAdmin() || $user->id === $report->user_id;
    }

    // dipanggil ReportController@destroy lewat authorize('delete', $report)
    public function delete(User $user, Report $report): bool
    {
        if (in_array($report->status, ['returned', 'donated', 'disposed'], true)) {
            return false;
        }

        return $user->isAdmin() || $user->id === $report->user_id;
    }
}
