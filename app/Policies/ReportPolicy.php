<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

/**
 * Kebijakan otorisasi granular (Anti-IDOR / Broken Access Control).
 * Memastikan pengguna hanya dapat mengubah atau menghapus laporan miliknya sendiri
 * dan laporan berstatus final (returned/donated/disposed) tidak dapat dimanipulasi user.
 */
class ReportPolicy
{
    public function view(?User $user, Report $report): bool
    {
        if ($report->status !== 'pending') {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->isAdmin() || $user->id === $report->user_id;
    }

    public function update(User $user, Report $report): bool
    {
        if (in_array($report->status, ['returned', 'donated', 'disposed'], true)) {
            return false;
        }

        return $user->isAdmin() || $user->id === $report->user_id;
    }

    public function delete(User $user, Report $report): bool
    {
        if (in_array($report->status, ['returned', 'donated', 'disposed'], true)) {
            return false;
        }

        return $user->isAdmin() || $user->id === $report->user_id;
    }
}
