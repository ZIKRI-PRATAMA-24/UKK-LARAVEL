@extends('Layouts/DashboardLayout')

@section('content')

<!-- Begin Page Content -->

<div class="container-fluid">


    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-center mt-5 mb-4">
        <div class="p-3 kanan">
            <img src="{{ asset('assets/img/orcatech.png') }}" class="gambar1-2">
        </div>
        <div class="garis"></div>
        <div class="p-3 kiri">
            <img src="{{ asset('assets/img/black-orca.png') }}" class="gambar1-1">
        </div>
    </div>

    {{-- ================= WELCOME ================= --}}
    <div class="row mb-4">

        <div class="col-12">

            <div class="card shadow border-0 overflow-hidden">

                <div class="card-body text-white py-5 px-4"
                    style="background: linear-gradient(135deg, #1f1f1f 0%, #343a40 100%); border-radius:15px;">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                        <div class="d-flex align-items-center">

                            {{-- FOTO PROFILE --}}
                            <div class="mr-4">

                                @if(auth()->user()->profile_photo)

                                <img src="{{ asset('profile/' . auth()->user()->profile_photo) }}"
                                    width="200"
                                    height="200"
                                    class="rounded-circle shadow"
                                    style="object-fit:cover;
                       border:4px solid white;">

                                @else

                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                                    width="200"
                                    height="200"
                                    class="rounded-circle shadow"
                                    style="border:4px solid white;">

                                @endif

                            </div>

                            {{-- TEXT WELCOME --}}
                            <div>

                                <h2 class="font-weight-bold text-white mb-2"
                                    style="font-size:32px; letter-spacing:1px;">

                                    Welcome Back,
                                    <span style="color:#00d4ff;">
                                        {{ ucwords(auth()->user()->name) }}
                                    </span>

                                </h2>





                                {{-- ROLE --}}
                                <div class="mb-3">

                                    @if(auth()->user()->role == 'admin')

                                    <span class="badge px-4 py-2 shadow-sm"
                                        style="background:#ff4d6d;
                   color:white;
                   font-size:14px;
                   border-radius:30px;
                   letter-spacing:1px;">

                                        <i class="fas fa-crown mr-1"></i>
                                        ADMIN ACCESS

                                    </span>

                                    @elseif(auth()->user()->role == 'worker')

                                    <span class="badge px-4 py-2 shadow-sm"
                                        style="background:#ffaa00;
                   color:white;
                   font-size:14px;
                   border-radius:30px;
                   letter-spacing:1px;">

                                        <i class="fas fa-user-cog mr-1"></i>
                                        WORKER PANEL

                                    </span>

                                    @else

                                    <span class="badge px-4 py-2 shadow-sm"
                                        style="background:#00c896;
                   color:white;
                   font-size:14px;
                   border-radius:30px;
                   letter-spacing:1px;">

                                        <i class="fas fa-user mr-1"></i>
                                        USER ACCOUNT

                                    </span>

                                    @endif

                                </div>





                                {{-- DESCRIPTION --}}
                                @if(auth()->user()->role == 'admin')

                                <div class="p-3 shadow-sm"
                                    style="background:rgba(255,255,255,0.08);
                                        border-left:4px solid #ff4d6d;
                                        border-radius:12px;
                                        max-width:600px;">

                                    <p class="mb-0 text-light"
                                        style="font-size:15px;
                                        line-height:1.8;">

                                        Anda memiliki akses penuh untuk mengelola pengguna,
                                        data alat, transaksi peminjaman, serta monitoring
                                        seluruh aktivitas sistem.

                                    </p>

                                </div>





                                @elseif(auth()->user()->role == 'worker')

                                <div class="p-3 shadow-sm"
                                    style="background:rgba(255,255,255,0.08);
               border-left:4px solid #ffaa00;
               border-radius:12px;
               max-width:600px;">

                                    <p class="mb-0 text-light"
                                        style="font-size:15px;
                   line-height:1.8;">

                                        Pantau proses peminjaman dan pengembalian alat,
                                        validasi transaksi, serta pastikan seluruh aktivitas
                                        berjalan dengan baik.

                                    </p>

                                </div>





                                @else

                                <div class="p-3 shadow-sm"
                                    style="background:rgba(255,255,255,0.08);
                                        border-left:4px solid #00c896;
                                        border-radius:12px;
                                        max-width:600px;">

                                    <p class="mb-0 text-light"
                                        style="font-size:15px;
                                                line-height:1.8;">

                                        Gunakan sistem untuk melakukan peminjaman alat,
                                        memantau status transaksi, dan mengelola aktivitas
                                        peminjaman Anda dengan mudah.

                                    </p>

                                </div>

                                @endif

                            </div>

                        </div>





                        {{-- ICON --}}
                        <div class="text-center mt-3 mt-md-0">

                            <i class="fas fa-laptop-house"
                                style="font-size:100px; opacity:0.2;"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>





    {{-- ================= QUICK MENU ================= --}}
    <div class="row">

        @if(auth()->user()->role == 'admin')

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <div class="mb-3">

                        <i class="fas fa-users text-success"
                            style="font-size:45px;"></i>

                    </div>

                    <h5 class="font-weight-bold">
                        Manajemen User
                    </h5>

                    <p class="text-muted small">
                        Kelola semua akun pengguna sistem
                    </p>

                    <a href="/User"
                        class="btn btn-success btn-sm px-4">

                        Enter

                    </a>

                </div>

            </div>

        </div>





        <div class="col-lg-2 col-md-6 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <div class="mb-3">

                        <i class="fas fa-tools text-info"
                            style="font-size:45px;"></i>

                    </div>

                    <h5 class="font-weight-bold">
                        Manajemen Alat
                    </h5>

                    <p class="text-muted small">
                        Kelola alat & kategori
                    </p>

                    <a href="/Alat"
                        class="btn btn-info btn-sm px-4">

                        Enter

                    </a>

                </div>

            </div>

        </div>





        <div class="col-lg-2 col-md-6 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <div class="mb-3">

                        <i class="fas fa-exchange-alt text-danger"
                            style="font-size:45px;"></i>

                    </div>

                    <h5 class="font-weight-bold">
                        Kelola Transaksi
                    </h5>

                    <p class="text-muted small">
                        Data peminjaman & pengembalian
                    </p>

                    <a href="/Data-Peminjaman"
                        class="btn btn-danger btn-sm px-4">

                        Enter

                    </a>

                </div>

            </div>

        </div>
        <div class="col-lg-2 col-md-6 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <div class="mb-3">

                        <i class="fas fa-undo-alt text-warning"
                            style="font-size:45px;"></i>

                    </div>

                    <h5 class="font-weight-bold">
                        Data Pengembalian
                    </h5>

                    <p class="text-muted small">
                        Kelola data pengembalian alat
                    </p>

                    <a href="/Data-Pengembalian"
                        class="btn btn-warning btn-sm px-4 text-white">

                        Enter

                    </a>

                </div>

            </div>

        </div>




        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <div class="mb-3">

                        <i class="fas fa-history text-dark"
                            style="font-size:45px;"></i>

                    </div>

                    <h5 class="font-weight-bold">
                        Log Aktivitas
                    </h5>

                    <p class="text-muted small">
                        Riwayat aktivitas pengguna
                    </p>

                    <a href="/Log"
                        class="btn btn-dark btn-sm px-4">

                        Enter

                    </a>

                </div>

            </div>

        </div>

        @endif





        {{-- ================= USER ================= --}}
        @if(auth()->user()->role == 'user')

        <div class="col-lg-6 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <i class="fas fa-toolbox text-success mb-3"
                        style="font-size:45px;"></i>

                    <h5 class="font-weight-bold">
                        Daftar Alat
                    </h5>

                    <p class="text-muted small">
                        Lihat alat yang tersedia
                    </p>

                    <a href="/Daftar-alat"
                        class="btn btn-success btn-sm px-4">

                        Enter

                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <i class="fas fa-undo text-warning mb-3"
                        style="font-size:45px;"></i>

                    <h5 class="font-weight-bold">
                        Pengembalian
                    </h5>

                    <p class="text-muted small">
                        Kembalikan alat yang dipinjam
                    </p>

                    <a href="/Pengembalian-Alat"
                        class="btn btn-warning btn-sm px-4 text-white">

                        Enter

                    </a>

                </div>

            </div>

        </div>

        @endif





        {{-- ================= WORKER ================= --}}
        @if(auth()->user()->role == 'worker')

        <div class="col-lg-4 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <i class="fas fa-check-circle text-success mb-3"
                        style="font-size:45px;"></i>

                    <h5 class="font-weight-bold">
                        Persetujuan
                    </h5>

                    <p class="text-muted small">
                        Validasi pengajuan pinjaman
                    </p>

                    <a href="/Penyetujuan-Pinjaman"
                        class="btn btn-success btn-sm px-4">

                        Enter

                    </a>

                </div>

            </div>

        </div>





        <div class="col-lg-4 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <i class="fas fa-eye text-info mb-3"
                        style="font-size:45px;"></i>

                    <h5 class="font-weight-bold">
                        Monitoring
                    </h5>

                    <p class="text-muted small">
                        Pantau pengembalian alat
                    </p>

                    <a href="/Pemantauan-Pengembalian"
                        class="btn btn-info btn-sm px-4">

                        Enter

                    </a>

                </div>

            </div>

        </div>





        <div class="col-lg-4 mb-4">

            <div class="card border-0 shadow h-100">

                <div class="card-body text-center">

                    <i class="fas fa-print text-warning mb-3"
                        style="font-size:45px;"></i>

                    <h5 class="font-weight-bold">
                        Cetak Laporan
                    </h5>

                    <p class="text-muted small">
                        Cetak laporan transaksi
                    </p>

                    <a href="/Mencetak-Laporan"
                        class="btn btn-warning btn-sm px-4 text-white">

                        Enter

                    </a>

                </div>

            </div>

        </div>

        @endif

    </div>





    {{-- ================= INFO ================= --}}
    <div class="card shadow border-0 mt-2">

        <div class="card-header text-white"
            style="background: linear-gradient(135deg, #1f1f1f 0%, #343a40 100%);">

            <h5 class="mb-0">
                📌 Informasi Sistem
            </h5>

        </div>

        <div class="card-body">

            <p class="text-muted">

                Selamat datang di sistem manajemen peminjaman alat.

            </p>

            <p style="text-align:justify; line-height:1.8;">

                Sistem ini membantu pengelolaan alat, peminjaman,
                pengembalian, monitoring transaksi, dan aktivitas pengguna
                agar lebih terstruktur, aman, dan efisien.

                Gunakan menu navigasi sesuai hak akses akun Anda
                untuk mengelola data dan aktivitas sistem.

            </p>

        </div>

    </div>

    <!-- Footer -->
    <!-- <div class="text-center mt-4 text-gray-500">
        <small>
            Login sebagai <b>{{ auth()->user()->role }}</b> |
            © {{ date('Y') }} Dashboard Laravel
        </small>
    </div> -->

</div>

<!-- 🔥 SweetAlert -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))

<script>
    Swal.fire({
        title: 'Selamat Datang 👋',
        text: "Halo {{ auth()->user()->name }}, login berhasil sebagai {{ auth()->user()->role }}",
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
    });
</script>

@endif

@endsection