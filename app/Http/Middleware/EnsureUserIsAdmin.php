<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    // dipanggil alias 'admin' di routes/web.php (didaftarin di bootstrap/app.php)
    public function handle(Request $request, Closure $next): Response
    {
        // cek role pake User.php@isAdmin(), kalo bukan admin ditolak 403
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Petugas / Admin Lost & Found.');
        }

        // lanjut ke controller admin yang dituju (Dashboard/AnalyticsDisposal/MasterDataController)
        return $next($request);
    }
}
