@extends('Layouts/DashboardLayout')

@section('content')







{{-- TOP ACTION --}}
<div class="d-flex justify-content-between mb-3">

    <h1 class="h3 mb-4 text-gray-800">
        Manajemen Alat & Kategori
    </h1>
    <div>

        {{-- TAMBAH KATEGORI --}}
        <button class="btn btn-secondary mr-2"
            data-toggle="modal"
            data-target="#tambahKategori">

            + Tambah Kategori

        </button>

        {{-- TAMBAH ALAT --}}
        <button class="btn text-white"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%); border:none;"
            data-toggle="modal"
            data-target="#tambahAlat">

            + Tambah Alat

        </button>

    </div>

</div>





{{-- =============================== --}}
{{-- LOOP KATEGORI --}}
{{-- =============================== --}}
@foreach($kategori as $k)

<div class="card shadow mb-4 border-0">

    {{-- HEADER --}}
    <div class="card-header text-white py-3 d-flex justify-content-between align-items-center"
        style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

        <h5 class="mb-0">
            {{ $k->nama_kategori }}
        </h5>

        <div>

            {{-- EDIT KATEGORI --}}
            <button class="btn btn-warning btn-sm"
                data-toggle="modal"
                data-target="#editKategori{{ $k->id }}">

                Edit

            </button>

            {{-- DELETE KATEGORI --}}
            <button class="btn btn-danger btn-sm"
                data-toggle="modal"
                data-target="#deleteKategori{{ $k->id }}">

                Hapus

            </button>

        </div>

    </div>





    {{-- TABLE --}}
    <div class="card-body p-0">

        <table class="table table-bordered table-hover mb-0">

            <thead style="background-color:#2f3542; color:white;">

                <tr>
                    <th width="70">No</th>
                    <th>Nama Alat</th>
                    <th width="120">Stok</th>
                    <th width="180">Status</th>
                    <th width="180">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($k->alat as $a)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $a->nama_alat }}</td>

                    <td>{{ $a->stok }}</td>

                    <td>

                        @if($a->stok > 0)

                        <span class="badge badge-success px-3 py-2">
                            Tersedia
                        </span>

                        @else

                        <span class="badge badge-danger px-3 py-2">
                            Tidak Tersedia
                        </span>

                        @endif

                    </td>

                    <td>

                        {{-- EDIT ALAT --}}
                        <button class="btn btn-warning btn-sm"
                            data-toggle="modal"
                            data-target="#editAlat{{ $a->id }}">

                            Edit

                        </button>

                        {{-- DELETE ALAT --}}
                        <button class="btn btn-danger btn-sm"
                            data-toggle="modal"
                            data-target="#deleteAlat{{ $a->id }}">

                            Hapus

                        </button>

                    </td>

                </tr>





                {{-- ====================================== --}}
                {{-- MODAL EDIT ALAT --}}
                {{-- ====================================== --}}
                <div class="modal fade"
                    id="editAlat{{ $a->id }}">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <div class="modal-header bg-warning text-white">

                                <h5 class="modal-title">
                                    Edit Alat
                                </h5>

                                <button type="button"
                                    class="close text-white"
                                    data-dismiss="modal">

                                    &times;

                                </button>

                            </div>

                            <form action="/alat/update/{{ $a->id }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <div class="modal-body">

                                    <div class="form-group">

                                        <label>Nama Alat</label>

                                        <input type="text"
                                            name="nama_alat"
                                            class="form-control"
                                            value="{{ $a->nama_alat }}">

                                    </div>

                                    <div class="form-group">

                                        <label>Kategori</label>

                                        <select name="kategori_id"
                                            class="form-control">

                                            @foreach($kategori as $kt)

                                            <option value="{{ $kt->id }}"
                                                {{ $a->kategori_id == $kt->id ? 'selected' : '' }}>

                                                {{ $kt->nama_kategori }}

                                            </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="form-group">

                                        <label>Stok</label>

                                        <input type="number"
                                            name="stok"
                                            class="form-control"
                                            value="{{ $a->stok }}">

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





                {{-- ====================================== --}}
                {{-- MODAL DELETE ALAT --}}
                {{-- ====================================== --}}
                <div class="modal fade"
                    id="deleteAlat{{ $a->id }}">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <div class="modal-header bg-danger text-white">

                                <h5 class="modal-title">
                                    Hapus Alat
                                </h5>

                                <button type="button"
                                    class="close text-white"
                                    data-dismiss="modal">

                                    &times;

                                </button>

                            </div>

                            <div class="modal-body">

                                Yakin ingin hapus
                                <b>{{ $a->nama_alat }}</b> ?

                            </div>

                            <div class="modal-footer">

                                <form action="/alat/delete/{{ $a->id }}"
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

                    <td colspan="5"
                        class="text-center text-muted">

                        Belum ada alat di kategori ini

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>





{{-- ====================================== --}}
{{-- MODAL EDIT KATEGORI --}}
{{-- ====================================== --}}
<div class="modal fade"
    id="editKategori{{ $k->id }}">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header bg-warning text-white">

                <h5 class="modal-title">
                    Edit Kategori
                </h5>

                <button type="button"
                    class="close text-white"
                    data-dismiss="modal">

                    &times;

                </button>

            </div>

            <form action="/kategori/update/{{ $k->id }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <input type="text"
                        name="nama_kategori"
                        class="form-control"
                        value="{{ $k->nama_kategori }}">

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





{{-- ====================================== --}}
{{-- MODAL DELETE KATEGORI --}}
{{-- ====================================== --}}
<div class="modal fade"
    id="deleteKategori{{ $k->id }}">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">
                    Hapus Kategori
                </h5>

                <button type="button"
                    class="close text-white"
                    data-dismiss="modal">

                    &times;

                </button>

            </div>

            <div class="modal-body">

                Yakin ingin hapus kategori
                <b>{{ $k->nama_kategori }}</b> ?

            </div>

            <div class="modal-footer">

                <form action="/kategori/delete/{{ $k->id }}"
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

@endforeach







{{-- ====================================== --}}
{{-- MODAL TAMBAH ALAT --}}
{{-- ====================================== --}}
<div class="modal fade"
    id="tambahAlat">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header text-white"
                style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

                <h5 class="modal-title">
                    Tambah Alat
                </h5>

                <button type="button"
                    class="close text-white"
                    data-dismiss="modal">

                    &times;

                </button>

            </div>

            <form action="/alat/store"
                method="POST">

                @csrf

                <div class="modal-body">

                    <div class="form-group">

                        <label>Nama Alat</label>

                        <input type="text"
                            name="nama_alat"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Kategori</label>

                        <select name="kategori_id"
                            class="form-control">

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach($kategori as $k)

                            <option value="{{ $k->id }}">
                                {{ $k->nama_kategori }}
                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Stok</label>

                        <input type="number"
                            name="stok"
                            class="form-control">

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





{{-- ====================================== --}}
{{-- MODAL TAMBAH KATEGORI --}}
{{-- ====================================== --}}
<div class="modal fade"
    id="tambahKategori">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header bg-secondary text-white">

                <h5 class="modal-title">
                    Tambah Kategori
                </h5>

                <button type="button"
                    class="close text-white"
                    data-dismiss="modal">

                    &times;

                </button>

            </div>

            <form action="/kategori/store"
                method="POST">

                @csrf

                <div class="modal-body">

                    <input type="text"
                        name="nama_kategori"
                        class="form-control"
                        placeholder="Nama kategori">

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary">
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