@extends('Layouts.DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800">
            Data Pengembalian
        </h3>

    </div>





    <div class="card shadow border-0">

        {{-- HEADER --}}
        <div class="card-header text-white py-3"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

            <h5 class="mb-0">
                CRUD Data Pengembalian
            </h5>

        </div>





        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0 text-center">

                    <thead style="background:#2f3542; color:white;">

                        <tr>

                            <th>No</th>
                            <th>User</th>
                            <th>Alat</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="200">
                                Aksi
                            </th>

                        </tr>

                    </thead>





                    <tbody>

                        @forelse($data as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->peminjaman->user->name }}
                            </td>

                            <td>
                                {{ $item->peminjaman->alat->nama_alat }}
                            </td>

                            <td>

                                @if($item->status == 'Terlambat')

                                <span class="badge badge-danger px-3 py-2">

                                    Terlambat

                                </span>

                                @else

                                <span class="badge badge-success px-3 py-2">

                                    Tepat Waktu

                                </span>

                                @endif

                            </td>

                            <td>
                                {{ $item->tanggal_pengembalian }}
                            </td>





                            <td>

                                <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#edit{{ $item->id }}">

                                    Edit

                                </button>





                                <button class="btn btn-danger btn-sm"
                                    data-toggle="modal"
                                    data-target="#delete{{ $item->id }}">

                                    Hapus

                                </button>

                            </td>

                        </tr>





                        {{-- EDIT --}}
                        <div class="modal fade"
                            id="edit{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form action="/Update-Pengembalian/{{ $item->id }}"
                                        method="POST">

                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning text-white">

                                            <h5>Edit Pengembalian</h5>

                                        </div>





                                        <div class="modal-body">

                                            <div class="form-group">
                                                <label>Tanggal Pengembalian</label>

                                                <input type="date"
                                                    name="tanggal_pengembalian"
                                                    class="form-control"
                                                    value="{{ $item->tanggal_pengembalian }}"
                                                    required>
                                            </div>

                                            <div class="form-group">
                                                <label>Status</label>

                                                <select name="status" class="form-control">

                                                    <option value="Tepat Waktu"
                                                        {{ $item->status == 'Tepat Waktu' ? 'selected' : '' }}>
                                                        Tepat Waktu
                                                    </option>

                                                    <option value="Terlambat"
                                                        {{ $item->status == 'Terlambat' ? 'selected' : '' }}>
                                                        Terlambat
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





                        {{-- DELETE --}}
                        <div class="modal fade"
                            id="delete{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <div class="modal-header bg-danger text-white">

                                        <h5>Konfirmasi</h5>

                                    </div>





                                    <div class="modal-body">

                                        Yakin hapus data ini?

                                    </div>





                                    <div class="modal-footer">

                                        <form action="/Delete-Pengembalian/{{ $item->id }}"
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

                            <td colspan="6"
                                class="text-muted">

                                Belum ada data pengembalian

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection