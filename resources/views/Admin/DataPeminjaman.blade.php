@extends('Layouts.DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800">
            Data Peminjaman
        </h3>





        {{-- BUTTON TAMBAH --}}
        <button class="btn text-white"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%); border:none;"
            data-toggle="modal"
            data-target="#createPeminjaman">

            + Tambah Peminjaman

        </button>

    </div>





    {{-- CARD --}}
    <div class="card shadow mb-4 border-0">

        {{-- HEADER --}}
        <div class="card-header text-white py-3"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

            <h5 class="mb-0">
                Data Pengajuan Peminjaman
            </h5>

        </div>





        {{-- BODY --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0">

                    {{-- HEAD --}}
                    <thead style="background:#2f3542; color:white;">

                        <tr>

                            <th width="70">
                                No
                            </th>

                            <th>
                                User
                            </th>

                            <th>
                                Alat
                            </th>

                            <th>
                                Jumlah
                            </th>

                            <th>
                                Alasan
                            </th>

                            <th>
                                Tanggal Kembali
                            </th>

                            <th>
                                Status
                            </th>

                            <th width="220">
                                Aksi
                            </th>

                        </tr>

                    </thead>





                    {{-- BODY --}}
                    <tbody>

                        @forelse($data as $item)

                        <tr>

                            {{-- NO --}}
                            <td>
                                {{ $loop->iteration }}
                            </td>





                            {{-- USER --}}
                            <td>

                                <div class="d-flex align-items-center">

                                    <img src="{{ asset('assets/img/undraw_profile.svg') }}"
                                        width="45"
                                        height="45"
                                        class="rounded-circle mr-3">

                                    <span class="font-weight-bold">

                                        {{ $item->user->name }}

                                    </span>

                                </div>

                            </td>





                            {{-- ALAT --}}
                            <td>

                                {{ $item->alat->nama_alat }}

                            </td>





                            {{-- JUMLAH --}}
                            <td>

                                <span class="badge badge-info px-3 py-2">

                                    {{ $item->jumlah }}

                                </span>

                            </td>





                            {{-- ALASAN --}}
                            <td>

                                {{ $item->alasan }}

                            </td>





                            {{-- TANGGAL --}}
                            <td>

                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}

                            </td>





                            {{-- STATUS --}}
                            <td>

                                @if($item->status == 'approved')

                                <span class="badge badge-success px-3 py-2">

                                    Approved

                                </span>

                                @elseif($item->status == 'rejected')

                                <span class="badge badge-danger px-3 py-2">

                                    Rejected

                                </span>

                                @elseif($item->status == 'returned')

                                <span class="badge badge-info px-3 py-2">

                                    Returned

                                </span>

                                @else

                                <span class="badge badge-warning px-3 py-2">

                                    Pending

                                </span>

                                @endif

                            </td>





                            {{-- AKSI --}}
                            <td>

                                {{-- EDIT --}}
                                <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#edit{{ $item->id }}">

                                    Edit

                                </button>





                                {{-- DELETE --}}
                                <button class="btn btn-danger btn-sm"
                                    data-toggle="modal"
                                    data-target="#delete{{ $item->id }}">

                                    Hapus

                                </button>

                            </td>

                        </tr>





                        {{-- ================= EDIT MODAL ================= --}}
                        <div class="modal fade"
                            id="edit{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form action="/Update-Peminjaman/{{ $item->id }}"
                                        method="POST">

                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning text-white">

                                            <h5>
                                                Edit Peminjaman
                                            </h5>

                                            <button class="close text-white"
                                                data-dismiss="modal">

                                                &times;

                                            </button>

                                        </div>





                                        <div class="modal-body">

                                            <div class="form-group">

                                                <label>Jumlah</label>

                                                <input type="number"
                                                    name="jumlah"
                                                    class="form-control"
                                                    value="{{ $item->jumlah }}">

                                            </div>





                                            <div class="form-group">

                                                <label>Alasan</label>

                                                <textarea
                                                    name="alasan"
                                                    class="form-control">{{ $item->alasan }}</textarea>

                                            </div>





                                            <div class="form-group">

                                                <label>Tanggal Kembali</label>

                                                <input type="date"
                                                    name="tanggal_kembali"
                                                    class="form-control"
                                                    value="{{ $item->tanggal_kembali }}">

                                            </div>





                                            <div class="form-group">

                                                <label>Status</label>

                                                <select name="status"
                                                    class="form-control">

                                                    <option value="pending"
                                                        {{ $item->status == 'pending' ? 'selected' : '' }}>

                                                        Pending

                                                    </option>

                                                    <option value="approved"
                                                        {{ $item->status == 'approved' ? 'selected' : '' }}>

                                                        Approved

                                                    </option>

                                                    <option value="rejected"
                                                        {{ $item->status == 'rejected' ? 'selected' : '' }}>

                                                        Rejected

                                                    </option>

                                                    <option value="returned"
                                                        {{ $item->status == 'returned' ? 'selected' : '' }}>

                                                        Returned

                                                    </option>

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





                        {{-- ================= DELETE MODAL ================= --}}
                        <div class="modal fade"
                            id="delete{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <div class="modal-header bg-danger text-white">

                                        <h5>
                                            Konfirmasi
                                        </h5>

                                        <button class="close text-white"
                                            data-dismiss="modal">

                                            &times;

                                        </button>

                                    </div>





                                    <div class="modal-body">

                                        Yakin hapus data peminjaman
                                        <b>{{ $item->user->name }}</b> ?

                                    </div>





                                    <div class="modal-footer">

                                        <form action="/Delete-Peminjaman/{{ $item->id }}"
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

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                Belum ada data peminjaman

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>





{{-- ================= CREATE MODAL ================= --}}
<div class="modal fade"
    id="createPeminjaman">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="/Create-Peminjaman"
                method="POST">

                @csrf

                <div class="modal-header text-white"
                    style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

                    <h5>
                        Tambah Peminjaman
                    </h5>

                    <button class="close text-white"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>





                <div class="modal-body">

                    {{-- USER --}}
                    <div class="form-group">

                        <label>User</label>

                        <select name="user_id"
                            class="form-control">

                            @foreach($users as $u)

                            <option value="{{ $u->id }}">

                                {{ $u->name }}

                            </option>

                            @endforeach

                        </select>

                    </div>





                    {{-- ALAT --}}
                    <div class="form-group">

                        <label>Alat</label>

                        <select name="alat_id"
                            class="form-control">

                            @foreach($alat as $a)

                            <option value="{{ $a->id }}">

                                {{ $a->nama_alat }}

                            </option>

                            @endforeach

                        </select>

                    </div>





                    {{-- JUMLAH --}}
                    <div class="form-group">

                        <label>Jumlah</label>

                        <input type="number"
                            name="jumlah"
                            class="form-control">

                    </div>





                    {{-- ALASAN --}}
                    <div class="form-group">

                        <label>Alasan</label>

                        <textarea
                            name="alasan"
                            class="form-control"></textarea>

                    </div>





                    {{-- TANGGAL --}}
                    <div class="form-group">

                        <label>Tanggal Kembali</label>

                        <input type="date"
                            name="tanggal_kembali"
                            class="form-control">

                    </div>





                    {{-- STATUS --}}
                    <div class="form-group">

                        <label>Status</label>

                        <select name="status"
                            class="form-control">

                            <option value="pending">
                                Pending
                            </option>

                            <option value="approved">
                                Approved
                            </option>

                            <option value="rejected">
                                Rejected
                            </option>

                            <option value="returned">
                                Returned
                            </option>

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





{{-- SWEET ALERT --}}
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





@if(session('delete'))

<script>

    Swal.fire({

        icon: 'success',

        title: 'Terhapus',

        text: "{{ session('delete') }}",

        timer: 2000,

        showConfirmButton: false

    });

</script>

@endif

@endsection