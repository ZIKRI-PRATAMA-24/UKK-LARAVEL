<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/global.css') }}" rel="stylesheet">

</head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('
        success ') }}',
        timer: 2000,
        showConfirmButton: false
    })
</script>

@endif
@if($errors->any())

<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: 'Periksa kembali input anda'
    })
</script>

@endif

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav gradiant3 sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center " href="index.html">
                <div class="sidebar-brand-icon">
                    <!-- <i class="fas fa-laugh-wink"></i> -->
                    <img src="{{ asset('assets/img/white-orca.png') }}" width="35" alt="">

                </div>
                <div
                    class="sidebar-brand-text mx-3">OrcaTech</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="/dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>


           {{-- ================= ADMIN ================= --}}
@if(auth()->user()->role == 'admin')

<hr class="sidebar-divider">

<div class="sidebar-heading">
    Admin Actions
</div>

<li class="nav-item {{ request()->is('User*') || request()->is('Alat*') || request()->is('Data-*') || request()->is('Log*') ? 'active' : '' }}">

    <a class="nav-link collapsed"
        href="#"
        data-toggle="collapse"
        data-target="#adminMenu"
        aria-expanded="true">

        <i class="fas fa-fw fa-cogs"></i>
        <span>Halaman Admin</span>
    </a>

    <div id="adminMenu"
        class="collapse"
        data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                Admin Actions:
            </h6>

            <a class="collapse-item"
                href="{{ url('/User') }}">
                User
            </a>

            <a class="collapse-item"
                href="{{ url('/Alat') }}">
                Alat
            </a>

            <a class="collapse-item"
                href="{{ url('/Data-Peminjaman') }}">
                Data Peminjaman
            </a>

            <a class="collapse-item"
                href="{{ url('/Data-Pengembalian') }}">
                Data Pengembalian
            </a>

            <a class="collapse-item"
                href="{{ url('/Log') }}">
                Log Aktivitas
            </a>

        </div>
    </div>
</li>

@endif



{{-- ================= USER ================= --}}
@if(auth()->user()->role == 'user')

<hr class="sidebar-divider">

<div class="sidebar-heading">
    User Actions
</div>

<li class="nav-item {{ request()->is('Daftar-alat') || request()->is('Pengembalian-Alat') ? 'active' : '' }}">

    <a class="nav-link collapsed"
        href="#"
        data-toggle="collapse"
        data-target="#userMenu"
        aria-expanded="true">

        <i class="fas fa-fw fa-user"></i>
        <span>Halaman User</span>
    </a>

    <div id="userMenu"
        class="collapse"
        data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                User Actions:
            </h6>

            <a class="collapse-item"
                href="{{ url('/Daftar-alat') }}">
                Daftar Alat
            </a>

            <a class="collapse-item"
                href="{{ url('/Pengembalian-Alat') }}">
                Pengembalian Alat
            </a>

        </div>
    </div>
</li>

@endif



{{-- ================= WORKER ================= --}}
@if(auth()->user()->role == 'worker')

<hr class="sidebar-divider">

<div class="sidebar-heading">
    Worker Actions
</div>

<li class="nav-item {{ request()->is('Penyetujuan-Pinjaman') || request()->is('Pemantauan-Pengembalian') || request()->is('Mencetak-Laporan') ? 'active' : '' }}">

    <a class="nav-link collapsed"
        href="#"
        data-toggle="collapse"
        data-target="#workerMenu"
        aria-expanded="true">

        <i class="fas fa-fw fa-briefcase"></i>
        <span>Halaman Worker</span>
    </a>

    <div id="workerMenu"
        class="collapse"
        data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                Worker Actions:
            </h6>

            <a class="collapse-item"
                href="{{ url('/Penyetujuan-Pinjaman') }}">
                Penyetujuan Pinjaman
            </a>

            <a class="collapse-item"
                href="{{ url('/Pemantauan-Pengembalian') }}">
                Pemantauan Pengembalian
            </a>

            <a class="collapse-item"
                href="{{ url('/Mencetak-Laporan') }}">
                Mencetak Laporan
            </a>

        </div>
    </div>
</li>

@endif


            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <!-- <div class="sidebar-heading">
                Addons
            </div> -->

            <!-- Nav Item - Pages Collapse Menu -->
            <!-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Pages</span>
                </a>
                <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Login Screens:</h6>
                        <a class="collapse-item" href="login.html">Login</a>
                        <a class="collapse-item" href="register.html">Register</a>
                        <a class="collapse-item" href="forgot-password.html">Forgot Password</a>
                        <div class="collapse-divider"></div>
                        <h6 class="collapse-header">Other Pages:</h6>
                        <a class="collapse-item" href="404.html">404 Page</a>
                        <a class="collapse-item" href="blank.html">Blank Page</a>
                    </div>
                </div>
            </li> -->

            <!-- Nav Item - Charts -->
            <!-- <li class="nav-item">
                <a class="nav-link" href="charts.html">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Charts</span></a>
            </li> -->

            <!-- Nav Item - Tables -->
            <!-- <li class="nav-item">
                <a class="nav-link" href="tables.html">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Tables</span></a>
            </li> -->

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">

                <!-- ================= TOPBAR ================= -->
                <nav class="navbar navbar-expand navbar-dark topbar mb-4 static-top px-4"
                    style="
        background: rgba(15,15,15,0.85);
        backdrop-filter: blur(14px);
        border-bottom:1px solid rgba(255,255,255,0.06);
        min-height:75px;
    ">

                    {{-- LEFT SIDE --}}
                    <div class="d-flex align-items-center">

                        {{-- LOGO --}}
                        <div class="mr-3">


                        </div>





                        {{-- BRAND --}}
                        <div>

                            <h4 class="mb-0 font-weight-bold"
                                style="
                    color:white;
                    letter-spacing:2px;
                    font-size:24px;
                ">

                                ORCATECH

                            </h4>

                            <small style="
                color:#9CA3AF;
                letter-spacing:1px;
            ">

                                Smart Inventory Management

                            </small>

                        </div>

                    </div>





                    {{-- RIGHT SIDE --}}
                    <ul class="navbar-nav ml-auto align-items-center">







                        {{-- USER DROPDOWN --}}
                        <li class="nav-item dropdown no-arrow">

                            <!-- <div style="
                background: rgba(255,255,255,0.06);
                padding:10px 18px;
                border-radius:14px;
                color:white;
                font-size:13px;
                border:1px solid rgba(255,255,255,0.05);
            "> -->
                            <a class="nav-link dropdown-toggle d-flex align-items-center"
                                href="#"
                                id="userDropdown"
                                role="button"
                                data-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">

                                {{-- USER INFO --}}
                                <div class="text-right mr-3 d-none d-lg-block">

                                    <div style="
                        color:white;
                        font-size:14px;
                        font-weight:600;
                    ">

                                        {{ ucwords(auth()->user()->name) }}

                                    </div>





                                    <small style="
                        color:#9CA3AF;
                        text-transform:uppercase;
                        letter-spacing:1px;
                    ">

                                        {{ auth()->user()->role }}

                                    </small>

                                </div>





                                {{-- PROFILE PHOTO --}}
                                @if(auth()->user()->profile_photo)

                                <img src="{{ asset('profile/' . auth()->user()->profile_photo) }}"
                                    class="rounded-circle shadow"
                                    style="
                        width:48px;
                        height:48px;
                        object-fit:cover;
                        border:2px solid rgba(255,255,255,0.15);
                    ">

                                @else

                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                                    class="rounded-circle shadow"
                                    style="
                        width:48px;
                        height:48px;
                        border:2px solid rgba(255,255,255,0.15);
                    ">

                                @endif

                            </a>

                            <!-- </div> -->







                            {{-- DROPDOWN MENU --}}
                            <div class="dropdown-menu dropdown-menu-right border-0 shadow-lg animated--fade-in"
                                aria-labelledby="userDropdown"
                                style="min-width:240px;border-radius:18px;background:#1a1a1a;overflow:hidden;">

                                {{-- PROFILE --}}
                                <a class="dropdown-item py-3 text-light"
                                    href="/Profile">

                                    <i class="fas fa-user-circle mr-2 text-info"></i>

                                    My Profile

                                </a>

                                {{-- LOGOUT --}}
                                <a class="dropdown-item py-3 text-danger"
                                    href="#"
                                    data-toggle="modal"
                                    data-target="#logoutModal">

                                    <i class="fas fa-sign-out-alt mr-2"></i>

                                    Logout

                                </a>

                            </div>

                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>


            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Muhammad Zikri Pratama 2026</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="/Login">Logout</a>
                </div>
            </div>
        </div>
    </div>


    <!-- End of Footer -->
    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('assets/js/demo/chart-area-demo.js')}}"></script>
    <script src="{{ asset('assets/js/demo/chart-pie-demo.js') }}"></script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js">


    </script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

</body>

</html>