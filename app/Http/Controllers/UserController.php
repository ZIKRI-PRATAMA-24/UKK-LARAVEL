<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Log;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use App\Models\Laporan;

class UserController extends Controller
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
    // DAFTAR ALAT
    // ===============================
    public function daftarAlat()
    {
        $alat = Alat::with('kategori')
            ->latest()
            ->get();

        return view(
            'User.DaftarAlat',
            compact('alat')
        );
    }






    // ===============================
    // PINJAM ALAT
    // ===============================
    public function pinjam(Request $request)
    {
        $request->validate([

            'alat_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'alasan' => 'required',
            'tanggal_kembali' => 'required'

        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // cek stok
        if ($request->jumlah > $alat->stok) {

            return back()->with(
                'error',
                'Stok alat tidak mencukupi'
            );
        }

        Peminjaman::create([

            'user_id' => auth()->id(),

            'alat_id' => $request->alat_id,

            'jumlah' => $request->jumlah,

            'alasan' => $request->alasan,

            'tanggal_kembali' => $request->tanggal_kembali,

            // PENTING
            'status' => 'pending'

        ]);

        $this->simpanLaporan(

            'Mengajukan peminjaman alat "' .

                $alat->nama_alat .

                '" sebanyak ' .

                $request->jumlah .

                ' unit dengan alasan "' .

                $request->alasan .

                '" dan tanggal kembali ' .

                $request->tanggal_kembali

        );

        return back()->with(
            'success',
            'Pengajuan berhasil dikirim'
        );
    }






    // ===============================
    // HALAMAN PENGEMBALIAN
    // ===============================
    public function pengembalian()
    {

        $data = Peminjaman::with('alat')

            ->where('user_id', auth()->id())

            ->where('status', 'approved')

            ->latest()

            ->get();





        return view(
            'User.PengembalianAlat',
            compact('data')
        );
    }






    // ===============================
    // KEMBALIKAN ALAT
    // ===============================
    public function kembalikan($id)
    {

        $pinjam = Peminjaman::with('alat')
            ->findOrFail($id);





        // STATUS TERLAMBAT / TEPAT WAKTU
        $status = now()->gt($pinjam->tanggal_kembali)

            ? 'Terlambat'

            : 'Tepat Waktu';





        // SIMPAN PENGEMBALIAN
        Pengembalian::create([

            'peminjaman_id' => $pinjam->id,
            'tanggal_pengembalian' => now(),
            'status' => $status

        ]);





        // UPDATE STATUS PINJAM
        $pinjam->update([

            'status' => 'returned'

        ]);





        // KEMBALIKAN STOCK
        $alat = $pinjam->alat;

        $alat->increment(
            'stok',
            $pinjam->jumlah
        );





        // LOG
        $this->simpanLog(

            '[PENGEMBALIAN] Mengembalikan alat "' .

                $pinjam->alat->nama_alat .

                '" sebanyak ' .

                $pinjam->jumlah .

                ' unit dengan status "' .

                $status .

                '"'

        );


        $this->simpanLaporan(

            'Mengembalikan alat "' .

                $pinjam->alat->nama_alat .

                '" dengan status ' .

                $status

        );





        return back()->with(
            'success',
            'Telah mengembalikan alat'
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
