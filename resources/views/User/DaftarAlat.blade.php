@extends('Layouts.DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800 font-weight-bold">
            Daftar Alat
        </h3>





        {{-- SEARCH --}}
        <input type="text"
            id="searchInput"
            class="form-control w-25 shadow-sm"
            placeholder="Cari alat..."
            style="border-radius:10px;">

    </div>





    {{-- CARD --}}
    <div class="card shadow mb-4 border-0">

        {{-- HEADER --}}
        <div class="card-header text-white py-3"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

            <h5 class="mb-0">
                Data Alat Tersedia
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
                                Nama Alat
                            </th>

                            <th>
                                Kategori
                            </th>

                            <th>
                                Stok
                            </th>

                            <th>
                                Status
                            </th>

                            <th width="180">
                                Aksi
                            </th>

                        </tr>

                    </thead>





                    {{-- BODY --}}
                    <tbody id="alatTable">

                        @forelse($alat as $item)

                        <tr class="alat-row">

                            {{-- NO --}}
                            <td>

                                {{ $loop->iteration }}

                            </td>





                            {{-- NAMA --}}
                            <td class="nama-alat">

                                <div class="d-flex align-items-center">

                                    <span class="font-weight-bold">

                                        {{ $item->nama_alat }}

                                    </span>

                                </div>

                            </td>





                            {{-- KATEGORI --}}
                            <td>

                                {{ $item->kategori->nama_kategori }}

                            </td>





                            {{-- STOK --}}
                            {{-- STOK --}}
                            <td>

                                {{ $item->stok }}

                            </td>





                            {{-- STATUS --}}
                            <td>

                                @if($item->stok > 0)

                                <span class="text-success font-weight-bold">

                                    Tersedia

                                </span>

                                @else

                                <span class="text-danger font-weight-bold">

                                    Tidak Tersedia

                                </span>

                                @endif

                            </td>





                            {{-- AKSI --}}
                            <td>

                                <button
                                    class="btn btn-info btn-sm px-4"
                                    data-toggle="modal"
                                    data-target="#pinjam{{ $item->id }}">

                                    Pinjam

                                </button>

                            </td>

                        </tr>





                        {{-- ================= MODAL PINJAM ================= --}}
                        <div class="modal fade"
                            id="pinjam{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form action="/Pinjam-Alat"
                                        method="POST">

                                        @csrf

                                        {{-- HEADER --}}
                                        <div class="modal-header text-white"
                                            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

                                            <h5>
                                                Pinjam Alat
                                            </h5>

                                            <button class="close text-white"
                                                data-dismiss="modal">

                                                &times;

                                            </button>

                                        </div>





                                        {{-- BODY --}}
                                        <div class="modal-body">

                                            <input type="hidden"
                                                name="alat_id"
                                                value="{{ $item->id }}">

                                            {{-- JUMLAH --}}
                                            <div class="form-group">

                                                <label>
                                                    Jumlah
                                                </label>

                                                <input type="number"
                                                    name="jumlah"
                                                    class="form-control"
                                                    required>

                                            </div>





                                            {{-- ALASAN --}}
                                            <div class="form-group">

                                                <label>
                                                    Alasan
                                                </label>

                                                <textarea
                                                    name="alasan"
                                                    class="form-control"
                                                    required></textarea>

                                            </div>





                                            {{-- TANGGAL --}}
                                            <div class="form-group">

                                                <label>
                                                    Tanggal Kembali
                                                </label>

                                                <input type="date"
                                                    name="tanggal_kembali"
                                                    class="form-control"
                                                    required>

                                            </div>

                                        </div>





                                        {{-- FOOTER --}}
                                        <div class="modal-footer border-0">

                                            <button class="btn text-white w-100"
                                                style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%); border:none;">

                                                Kirim Pengajuan

                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                        @empty

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                Belum ada alat tersedia

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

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

        text: "{{ session('success') }}",

        timer: 2000,

        showConfirmButton: false

    });
</script>

@endif





@if(session('error'))

<script>
    Swal.fire({

        icon: 'error',

        title: 'Gagal',

        text: "{{ session('error') }}",

        timer: 2000,

        showConfirmButton: false

    });
</script>

@endif





{{-- SEARCH --}}
<script>
    document.getElementById('searchInput')
        .addEventListener('keyup', function() {

            let value = this.value.toLowerCase();

            document.querySelectorAll('.alat-row')
                .forEach(row => {

                    let nama = row.querySelector('.nama-alat')
                        .innerText.toLowerCase();

                    if (nama.includes(value)) {

                        row.style.display = '';

                        row.style.animation =
                            'blink .7s ease';

                    } else {

                        row.style.display = 'none';

                    }

                });

        });
</script>





{{-- ANIMATION --}}
<style>
    @keyframes blink {

        0% {

            background: #00c6ff;

        }

        100% {

            background: transparent;

        }

    }
</style>

@endsection