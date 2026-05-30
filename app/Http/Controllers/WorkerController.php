<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Laporan;

class WorkerController extends Controller
{

    private function simpanLaporan($aktivitas)
    {
        Laporan::create([

            'nama_user' => auth()->user()->name,

            'role' => auth()->user()->role,

            'aktivitas' => $aktivitas,

            'profile' => auth()->user()->photo ?? null

        ]);
    }
    // ===============================
    // HALAMAN PENYETUJUAN
    // ===============================
    public function penyetujuan()
    {
        $data = Peminjaman::with([
            'user',
            'alat.kategori'
        ])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view(
            'Worker.PenyetujuanPinjaman',
            compact('data')
        );
    }






    // ===============================
    // APPROVE PINJAMAN
    // ===============================
    public function approve($id)
    {

        $data = Peminjaman::with([
            'user',
            'alat'
        ])->findOrFail($id);





        // UPDATE STATUS
        $data->update([

            'status' => 'approved',
            'approved_by' => auth()->id()

        ]);





        // KURANGI STOCK
        $data->alat->decrement(
            'stok',
            $data->jumlah
        );





        // LOG
        $this->simpanLog(

            '[APPROVE] Menyetujui pengajuan alat "' .

                $data->alat->nama_alat .

                '" milik user "' .

                $data->user->name .

                '" sebanyak ' .

                $data->jumlah .

                ' unit'

        );

        $this->simpanLaporan(

            'Menyetujui pengajuan peminjaman alat "' .

                $data->alat->nama_alat .

                '" milik user "' .

                $data->user->name .

                '"'

        );







        return back()->with(
            'success',
            'Pengajuan berhasil disetujui'
        );
    }






    // ===============================
    // REJECT PINJAMAN
    // ===============================
    public function reject($id)
    {

        $data = Peminjaman::with([
            'user',
            'alat'
        ])->findOrFail($id);





        // UPDATE STATUS
        $data->update([

            'status' => 'rejected'

        ]);





        // LOG
        $this->simpanLog(

            '[REJECT] Menolak pengajuan alat "' .

                $data->alat->nama_alat .

                '" milik user "' .

                $data->user->name .

                '" sebanyak ' .

                $data->jumlah .

                ' unit'

        );

        $this->simpanLaporan(

            'Menolak pengajuan peminjaman alat "' .

                $data->alat->nama_alat .

                '" milik user "' .

                $data->user->name .

                '"'

        );





        return back()->with(
            'success',
            'Pengajuan berhasil ditolak'
        );
    }






    // ===============================
    // MONITORING PENGEMBALIAN
    // ===============================
    public function monitoring()
    {

        $data = Pengembalian::with([

            'peminjaman.user',
            'peminjaman.alat.kategori'

        ])

            ->latest()

            ->get();





        return view(
            'Worker.PemantauanPengembalian',
            compact('data')
        );
    }






    // ===============================
    // HALAMAN LAPORAN
    // ===============================
    public function laporan()
    {
        $data = Laporan::latest()->get();

        return view(
            'Worker.MencetakLaporan',
            compact('data')
        );
    }





    // ===============================
    // SIMPAN LOG
    // ===============================
    private function simpanLog($aktivitas)
    {

        if (auth()->check()) {

            Log::create([

                'user_id' => auth()->id(),
                'nama_user' => auth()->user()->name,
                'role' => auth()->user()->role,
                'aktivitas' => $aktivitas

            ]);
        }
    }
}
