<?php

namespace App\Services;

use App\Models\ItemReturn;
use App\Models\Report;
use App\Models\User;

class ProfileService
{
    public function getProfileSummary(User $user): array
    {
        // dipanggil ProfileController@show -> hitung ringkasan dari User.php, ItemReturn.php, & Report.php
        return [
            'total_reports' => $user->reports()->count(),
            'active_reports' => $user->reports()->whereIn('status', ['pending', 'published', 'claimed'])->count(),
            'total_claims' => $user->claims()->count(),
            'approved_claims' => $user->claims()->where('status', 'approved')->count(),
            'received_returns' => ItemReturn::where('received_by_user_id', $user->id)->count(),
            'pending_admin_queue' => $user->isAdmin() ? Report::where('status', 'pending')->count() : 0,
        ];
    }

    public function updateProfile(User $user, array $data): User
    {
        // dipanggil ProfileController@update (lolos UpdateProfileRequest.php) -> cuma update name & phone di User.php
        $user->update([
            'name' => trim((string) $data['name']),
            'phone' => isset($data['phone']) && trim((string) $data['phone']) !== ''
                ? trim((string) $data['phone'])
                : null,
        ]);

        return $user->refresh();
    }

    public function updatePassword(User $user, string $newPassword): void
    {
        // dipanggil ProfileController@updatePassword (lolos UpdatePasswordRequest.php) -> simpan password baru (auto hash di User.php)
        $user->update([
            'password' => $newPassword,
        ]);
    }
}
