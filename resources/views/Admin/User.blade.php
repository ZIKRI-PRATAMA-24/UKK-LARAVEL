@extends('Layouts/DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800">
            Manajemen User
        </h3>

        <button class="btn text-white"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%); border:none;"
            data-toggle="modal"
            data-target="#createUser">

            + Tambah User

        </button>

    </div>





    {{-- ================= LOOP ROLE ================= --}}
    @foreach($roles as $role => $data)

    <div class="card shadow mb-4 border-0">

        <div class="card-header text-white py-3"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

            <h5 class="mb-0 text-capitalize">
                {{ $role }}
            </h5>

        </div>

        <div class="card-body p-0">

            <table class="table table-bordered table-hover text-center mb-0">

                <thead style="background:#2f3542; color:white;">

                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="200">Option</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $u)

                    <tr>

                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>

                        <td>

                            <span class="badge badge-primary px-3 py-2">
                                {{ $u->role }}
                            </span>

                        </td>

                        <td>

                            <button class="btn btn-warning btn-sm"
                                data-toggle="modal"
                                data-target="#edit{{ $u->id }}">

                                Edit

                            </button>

                            <button class="btn btn-danger btn-sm"
                                data-toggle="modal"
                                data-target="#delete{{ $u->id }}">

                                Hapus

                            </button>

                        </td>

                    </tr>





                    {{-- MODAL EDIT --}}
                    <div class="modal fade"
                        id="edit{{ $u->id }}">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <form action="/User/{{ $u->id }}"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header bg-warning text-white">

                                        <h5>Edit User</h5>

                                        <button type="button"
                                            class="close text-white"
                                            data-dismiss="modal">

                                            &times;

                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <div class="form-group">

                                            <label>Nama</label>

                                            <input type="text"
                                                name="name"
                                                class="form-control"
                                                value="{{ $u->name }}">

                                        </div>

                                        <div class="form-group">

                                            <label>Email</label>

                                            <input type="email"
                                                name="email"
                                                class="form-control"
                                                value="{{ $u->email }}">

                                        </div>

                                        <div class="form-group">

                                            <label>Role</label>

                                            <select name="role"
                                                class="form-control">

                                                @foreach($allRoles as $role)

                                                <option value="{{ $role }}"
                                                    {{ $u->role == $role ? 'selected' : '' }}>

                                                    {{ ucfirst($role) }}

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                    <div class="modal-footer">

                                        <button class="btn btn-warning">
                                            Update
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>





                    {{-- MODAL DELETE --}}
                    <div class="modal fade"
                        id="delete{{ $u->id }}">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <div class="modal-header bg-danger text-white">

                                    <h5>Konfirmasi</h5>

                                    <button type="button"
                                        class="close text-white"
                                        data-dismiss="modal">

                                        &times;

                                    </button>

                                </div>

                                <div class="modal-body">

                                    Yakin hapus
                                    <b>{{ $u->name }}</b> ?

                                </div>

                                <div class="modal-footer">

                                    <form action="/User/{{ $u->id }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                    @empty

                    <tr>

                        <td colspan="4" class="text-muted">
                            Tidak ada data
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @endforeach







    {{-- ================= MODAL CREATE USER ================= --}}
    <div class="modal fade"
        id="createUser">

        <div class="modal-dialog">

            <div class="modal-content">

                <form action="/User"
                    method="POST">

                    @csrf

                    <div class="modal-header text-white"
                        style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

                        <h5>Tambah User</h5>

                        <button type="button"
                            class="close text-white"
                            data-dismiss="modal">

                            &times;

                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="form-group">

                            <label>Nama</label>

                            <input type="text"
                                name="name"
                                class="form-control">

                        </div>

                        <div class="form-group">

                            <label>Email</label>

                            <input type="email"
                                name="email"
                                class="form-control">

                        </div>

                        <div class="form-group">

                            <label>Password</label>

                            <input type="password"
                                name="password"
                                class="form-control">

                        </div>

                        <div class="form-group">

                            <label>Role</label>

                            <select name="role"
                                class="form-control">

                                <option value="">
                                    -- Pilih Role --
                                </option>

                                @foreach($allRoles as $r)

                                <option value="{{ $r }}">

                                    {{ ucfirst($r) }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button class="btn text-white"
                            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%); border:none;">

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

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

@if(session('delete'))

<script>
    Swal.fire({
        icon: 'success',
        title: 'Terhapus',
        text: '{{ session('
        delete ') }}',
        timer: 2000,
        showConfirmButton: false
    })
</script>

@endif

@endsection