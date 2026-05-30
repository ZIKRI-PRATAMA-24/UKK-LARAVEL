<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Alat;
use App\Models\Log;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class WebController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        return view('Dashboard/Dashboard');
    }



    /*
    |--------------------------------------------------------------------------
    | SIMPAN LOG AKTIVITAS
    |--------------------------------------------------------------------------
    */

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



    /*
    |--------------------------------------------------------------------------
    | CRUD USER
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $roles = User::all()->groupBy('role');

        $allRoles = User::select('role')
            ->distinct()
            ->pluck('role');

        return view('Admin/User', compact(
            'roles',
            'allRoles'
        ));
    }

    public function user()
    {
        return view('Admin/User');
    }

    // tambah user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ]);

        $this->simpanLog(
            'Menambahkan user: ' . $request->name
        );

        return back()->with(
            'success',
            'User berhasil ditambahkan!'
        );
    }

    // update user
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required|in:admin,worker,user'
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role
        ]);

        $this->simpanLog(
            'Mengupdate user: ' . $request->name
        );

        return back()->with(
            'success',
            'Data user berhasil diupdate'
        );
    }

    // delete user
    public function destroy($id)
    {
        if (auth()->id() == $id) {

            return back()->with(
                'error',
                'Tidak bisa hapus akun sendiri'
            );
        }

        $user = User::findOrFail($id);

        $nama = $user->name;

        $user->delete();

        $this->simpanLog(
            'Menghapus user: ' . $nama
        );

        return back()->with(
            'delete',
            'User berhasil dihapus'
        );
    }



    /*
    |--------------------------------------------------------------------------
    | CRUD ALAT
    |--------------------------------------------------------------------------
    */

    public function alat()
    {
        $alat = Alat::with('kategori')->get();

        $kategori = Kategori::all();

        return view(
            'Admin/Alat',
            compact('alat', 'kategori')
        );
    }

    // tambah alat
    public function storeAlat(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|integer|min:0'
        ]);

        Alat::create([
            'nama_alat' => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'stok' => $request->stok
        ]);

        $this->simpanLog(
            'Menambahkan alat: ' . $request->nama_alat
        );

        return redirect()->back()->with(
            'success',
            'Data alat berhasil ditambahkan'
        );
    }

    // update alat
    public function updateAlat(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|integer|min:0'
        ]);

        $alat = Alat::findOrFail($id);

        $alat->update([
            'nama_alat' => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'stok' => $request->stok
        ]);

        $this->simpanLog(
            'Mengupdate alat: ' . $request->nama_alat
        );

        return redirect()->back()->with(
            'success',
            'Data alat berhasil diupdate'
        );
    }

    // delete alat
    public function destroyAlat($id)
    {
        $alat = Alat::findOrFail($id);

        $nama = $alat->nama_alat;

        $alat->delete();

        $this->simpanLog(
            'Menghapus alat: ' . $nama
        );

        return back()->with(
            'success',
            'Alat berhasil dihapus'
        );
    }



    /*
    |--------------------------------------------------------------------------
    | CRUD KATEGORI
    |--------------------------------------------------------------------------
    */

    // tambah kategori
    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|min:3'
        ], [
            'nama_kategori.required' =>
            'Nama kategori wajib diisi',

            'nama_kategori.min' =>
            'Nama kategori minimal 3 karakter'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        $this->simpanLog(
            'Menambahkan kategori: ' .
                $request->nama_kategori
        );

        return back()->with(
            'success',
            'Kategori berhasil ditambahkan'
        );
    }

    // update kategori
    public function updateKategori(
        Request $request,
        $id
    ) {

        $request->validate([
            'nama_kategori' => 'required|min:3'
        ], [
            'nama_kategori.required' =>
            'Nama kategori wajib diisi',

            'nama_kategori.min' =>
            'Nama kategori minimal 3 karakter'
        ]);

        Kategori::findOrFail($id)->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        $this->simpanLog(
            'Mengupdate kategori: ' .
                $request->nama_kategori
        );

        return back()->with(
            'success',
            'Kategori berhasil diupdate'
        );
    }

    // delete kategori
    public function destroyKategori($id)
    {
        $kategori = Kategori::findOrFail($id);

        $nama = $kategori->nama_kategori;

        $kategori->delete();

        $this->simpanLog(
            'Menghapus kategori: ' . $nama
        );

        return back()->with(
            'success',
            'Kategori berhasil dihapus'
        );
    }




    /*
    |--------------------------------------------------------------------------
    | DATA PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function data_peminjaman()
    {
        $data = Peminjaman::with([
            'user',
            'alat'
        ])->latest()->get();

        $users = User::where('role', 'user')->get();

        $alat = Alat::all();

        return view(
            'Admin.DataPeminjaman',
            compact(
                'data',
                'users',
                'alat'
            )
        );
    }








    /*
    |--------------------------------------------------------------------------
    | CREATE PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function create_peminjaman(Request $request)
    {
        $request->validate([

            'user_id' => 'required',
            'alat_id' => 'required',
            'jumlah' => 'required',
            'alasan' => 'required',
            'tanggal_kembali' => 'required',
            'status' => 'required'

        ]);

        Peminjaman::create([

            'user_id' => $request->user_id,
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status

        ]);

        $this->simpanLog(
            'Admin menambahkan data peminjaman'
        );

        return back()->with(
            'success',
            'Data peminjaman berhasil ditambahkan'
        );
    }








    /*
    |--------------------------------------------------------------------------
    | UPDATE PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function update_peminjaman(
        Request $request,
        $id
    ) {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([

            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status

        ]);

        $this->simpanLog(
            'Admin mengedit data peminjaman'
        );

        return back()->with(
            'success',
            'Data peminjaman berhasil diupdate'
        );
    }





    /*
    |--------------------------------------------------------------------------
    | DELETE PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    public function delete_peminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->delete();

        $this->simpanLog(
            'Admin menghapus data peminjaman'
        );

        return back()->with(
            'delete',
            'Data peminjaman berhasil dihapus'
        );
    }








    /*
    |--------------------------------------------------------------------------
    | DATA PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    public function data_pengembalian()
    {
        $data = Pengembalian::with([

            'peminjaman.user',

            'peminjaman.alat'

        ])->latest()->get();





        return view(
            'Admin.DataPengembalian',
            compact('data')
        );
    }









    /*
    |--------------------------------------------------------------------------
    | UPDATE PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    public function update_pengembalian(
        Request $request,
        $id
    ) {

        $data = Pengembalian::findOrFail($id);





        $data->update([

            'tanggal_pengembalian' =>
            $request->tanggal_pengembalian,

            'status' => $request->status

        ]);





        $this->simpanLog(
            '[ADMIN] Mengupdate data pengembalian ID #' .
                $data->id
        );








        return back()->with(
            'success',
            'Data pengembalian berhasil diupdate'
        );
    }









    /*
    |--------------------------------------------------------------------------
    | DELETE PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    public function delete_pengembalian($id)
    {
        $data = Pengembalian::findOrFail($id);





        $this->simpanLog(
            '[ADMIN] Menghapus data pengembalian alat "' .
                $data->peminjaman->alat->nama_alat .
                '"'
        );









        $data->delete();





        return back()->with(
            'delete',
            'Data pengembalian berhasil dihapus'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LOG AKTIVITAS
    |--------------------------------------------------------------------------
    */

    public function log()
    {
        $log = Log::with('user')
            ->latest()
            ->get();

        return view(
            'Admin/Log',
            compact('log')
        );
    }



    /*
    |--------------------------------------------------------------------------
    | USER MENU
    |--------------------------------------------------------------------------
    */

    public function daftar_alat()
    {
        return view('User/DaftarAlat');
    }

    public function pengajuan_pinjaman()
    {
        return view('User/PengajuanPinjaman');
    }

    public function pengembalian_Alat()
    {
        return view('User/PengembalianAlat');
    }



    /*
    |--------------------------------------------------------------------------
    | WORKER MENU
    |--------------------------------------------------------------------------
    */

    public function penyetujuan_pinjaman()
    {
        return view('Worker/PenyetujuanPinjaman');
    }

    public function pemantauan_pengembalian()
    {
        return view('Worker/PemantauanPengembalian');
    }

    // public function mencetak_laporan()
    // {
    //     return view('Worker/MencetakLaporan');
    // }



    /*
    |--------------------------------------------------------------------------
    | LOGIN & REGISTER
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        return view('Login/Login');
    }

    public function register()
    {
        return view('Register/Register');
    }

    // proses register
    public function proses_register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect('/Login')->with(
            'success',
            'Register berhasil, silahkan login'
        );
    }

    // proses login
    public function proses_login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = User::where(
            'email',
            $credentials['email']
        )->first();

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            Auth::login($user);

            $this->simpanLog(
                'Login ke sistem'
            );

            return redirect('/dashboard')->with(
                'success',
                'Login Successfully'
            );
        }

        return back()
            ->withInput()
            ->with(
                'error',
                'Email atau password salah'
            );
    }

    // logout
    public function logout(Request $request)
    {
        $this->simpanLog(
            'Logout dari sistem'
        );

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/Login')->with(
            'logout',
            'Logout Successfully'
        );
    }
    /*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

    public function profile()
    {
        return view('Profile/Profile');
    }


    // update photo
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $file = $request->file('photo');

        $filename = time() . '.' . $file->getClientOriginalExtension();

        // folder public/profile
        $file->move(public_path('profile'), $filename);

        $user = auth()->user();

        $user->profile_photo = $filename;

        $user->save();

        return back()->with('success', 'Foto berhasil diupdate');
    }



    // update username
    public function updateUsername(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255'
        ]);

        auth()->user()->update([
            'name' => $request->name
        ]);

        return back()->with(
            'success',
            'Username berhasil diupdate'
        );
    }



    // update email
    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . auth()->id()
        ]);

        auth()->user()->update([
            'email' => $request->email
        ]);

        return back()->with(
            'success',
            'Email berhasil diupdate'
        );
    }



    // update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed'
        ]);

        auth()->user()->update([
            'password' => bcrypt($request->password)
        ]);

        return back()->with(
            'success',
            'Password berhasil diupdate'
        );
    }
}
