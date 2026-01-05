<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /* ================= REDIRECT & ROLE ================= */

    protected function redirectByRole(): string
    {
        $user = Auth::user();

        return match ($user?->role) {
            'admin', 'owner' => '/admin',
            'user'           => '/',
            default          => '/login',
        };
    }

    protected function isAdmin(): bool
    {
        return Auth::check() && in_array(Auth::user()->role, ['admin', 'owner']);
    }

    protected function isOwner(): bool
    {
        return Auth::check() && Auth::user()->role === 'owner';
    }

    protected function requireRole(array $roles)
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses.');
        }
    }

    /* ================= UTIL ================= */

    protected function authUser()
    {
        return Auth::user();
    }

    protected function rupiah(int|float $nominal): string
    {
        return 'Rp ' . number_format($nominal, 0, ',', '.');
    }

    protected function abortIfNotFound($model, string $message = 'Data tidak ditemukan')
    {
        if (! $model) {
            abort(404, $message);
        }
    }

    /* ================= FLASH MESSAGE ================= */

    protected function success(string $message)
    {
        session()->flash('success', $message);
    }

    protected function error(string $message)
    {
        session()->flash('error', $message);
    }
}
