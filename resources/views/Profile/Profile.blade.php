@extends('Layouts/DashboardLayout')

@section('content')

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                {{-- HEADER --}}
                <div class="card-header text-white py-3"
                    style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

                    <h4 class="mb-0">
                        Profile Saya
                    </h4>

                </div>





                {{-- BODY --}}
                <div class="card-body text-center">

                    {{-- FOTO --}}
                    @if(auth()->user()->profile_photo)

                    <img src="{{ asset('profile/' . auth()->user()->profile_photo) }}"
                        width="140"
                        height="140"
                        class="rounded-circle shadow mb-3"
                        style="object-fit:cover;">

                    @else

                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                        width="140"
                        height="140"
                        class="rounded-circle shadow mb-3">

                    @endif

                    <br>

                    <button class="btn btn-dark btn-sm mb-4"
                        data-toggle="modal"
                        data-target="#editPhoto">

                        Edit Foto

                    </button>





                    {{-- INFO --}}
                    <div class="row text-left">

                        <div class="col-md-6 mb-3">

                            <div class="card border-left-primary shadow h-100">

                                <div class="card-body">

                                    <h6>Username</h6>

                                    <h5 class="font-weight-bold">
                                        {{ auth()->user()->name }}
                                    </h5>

                                    <button class="btn btn-primary btn-sm mt-2"
                                        data-toggle="modal"
                                        data-target="#editUsername">

                                        Edit

                                    </button>

                                </div>

                            </div>

                        </div>





                        <div class="col-md-6 mb-3">

                            <div class="card border-left-success shadow h-100">

                                <div class="card-body">

                                    <h6>Email</h6>

                                    <h5 class="font-weight-bold">
                                        {{ auth()->user()->email }}
                                    </h5>

                                    <button class="btn btn-success btn-sm mt-2"
                                        data-toggle="modal"
                                        data-target="#editEmail">

                                        Edit

                                    </button>

                                </div>

                            </div>

                        </div>





                        <div class="col-md-12">

                            <div class="card border-left-danger shadow">

                                <div class="card-body">

                                    <h6>Password</h6>

                                    <h5 class="font-weight-bold">
                                        ********
                                    </h5>

                                    <button class="btn btn-danger btn-sm mt-2"
                                        data-toggle="modal"
                                        data-target="#editPassword">

                                        Ganti Password

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>






{{-- MODAL FOTO --}}
<div class="modal fade" id="editPhoto">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="/profile/photo"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header bg-dark text-white">

                    <h5>Edit Foto Profile</h5>

                    <button type="button"
                        class="close text-white"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <input type="file"
                        name="photo"
                        class="form-control"
                        required>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-dark">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>





{{-- MODAL USERNAME --}}
<div class="modal fade" id="editUsername">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="/profile/username"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header bg-primary text-white">

                    <h5>Edit Username</h5>

                </div>

                <div class="modal-body">

                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ auth()->user()->name }}">

                </div>

                <div class="modal-footer">

                    <button class="btn btn-primary">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>






{{-- MODAL EMAIL --}}
<div class="modal fade" id="editEmail">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="/profile/email"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header bg-success text-white">

                    <h5>Edit Email</h5>

                </div>

                <div class="modal-body">

                    <input type="email"
                        name="email"
                        class="form-control"
                        value="{{ auth()->user()->email }}">

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>






{{-- MODAL PASSWORD --}}
<div class="modal fade" id="editPassword">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="/profile/password"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header bg-danger text-white">

                    <h5>Ganti Password</h5>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Password Baru</label>

                        <input type="password"
                            name="password"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Konfirmasi Password</label>

                        <input type="password"
                            name="password_confirmation"
                            class="form-control">

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-danger">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>






{{-- SWEET ALERT --}}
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

@endsection