<?php

namespace App\Observers;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;

class PembayaranObserver
{
    /**
     * Handle the Pembayaran "created" event.
     */
    public function created(Pembayaran $pembayaran): void
    {
        // hanya jika berhasil
        if ($pembayaran->status_pembayaran !== 'berhasil') {
            return;
        }

        $donasi = $pembayaran->donasi;

        if(!$donasi || !$donasi->kampanye) {
            return;
        }

        $donasi->kampanye->increment(
            'dana_terkumpul', 
            $pembayaran->jumlah_pembayaran
        );
    }

    /**
     * Handle the Pembayaran "updated" event.
     */
    public function updated(Pembayaran $pembayaran): void
    {
        // hanya saat status berubah menjadi berhasil
        if (! $pembayaran->isDirty('status_pembayaran')) {
            return;
        }

        $oldStatus = $pembayaran->getOriginal('status_pembayaran');
        $newStatus = $pembayaran->status_pembayaran;

        $donasi = $pembayaran->donasi;
        $kampanye = $donasi?->kampanye;

        if (! $kampanye) {
            return;
        }

        DB::transaction(function () use (
            $oldStatus, 
            $newStatus, 
            $pembayaran, 
            $kampanye) {

            // CASE 1: pending/gagal → berhasil (tambah dana)
            if ($oldStatus !== 'berhasil' && $newStatus === 'berhasil') {
                $kampanye->increment(
                    'dana_terkumpul',
                    $pembayaran->jumlah_pembayaran
                );
            }

            // CASE 2: berhasil → pending/gagal (rollback)
            if ($oldStatus === 'berhasil' && $newStatus !== 'berhasil') {
                $kampanye->decrement(
                    'dana_terkumpul',
                    $pembayaran->jumlah_pembayaran
                );

                //proteksi agar tidak minus
                if ($kampanye->dana_terkumpul < 0) {
                    $kampanye->update(['dana_terkumpul' => 0]);
                }
            }

            // simpan audit log
            AuditPembayaran::create([
                'pembayaran_id'     => $pembayaran->pembayaran_id,
                'user_id'           => Auth::id(),
                'status_lama'       => $oldStatus,
                'status_baru'       => $newStatus,
                'jumlah_pembayaran' => $pembayaran->jumlah_pembayaran,
                'waktu_perubahan'   => now(),
            ]);
        });
    }

    /**
     * Handle the Pembayaran "deleted" event.
     */
    public function deleted(Pembayaran $pembayaran): void
    {
        //
    }

    /**
     * Handle the Pembayaran "restored" event.
     */
    public function restored(Pembayaran $pembayaran): void
    {
        //
    }

    /**
     * Handle the Pembayaran "force deleted" event.
     */
    public function forceDeleted(Pembayaran $pembayaran): void
    {
        //
    }
}
