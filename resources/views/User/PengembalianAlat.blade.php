@extends('Layouts.DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800 font-weight-bold">
            Pengembalian Alat
        </h3>

    </div>





    {{-- CARD --}}
    <div class="card shadow mb-4 border-0">

        {{-- HEADER --}}
        <div class="card-header text-white py-3"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

            <h5 class="mb-0">
                Data Pengembalian Alat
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
                                Jumlah
                            </th>

                            <th>
                                Tanggal Kembali
                            </th>

                            <th width="180">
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





                            {{-- ALAT --}}
                            <td>

                                <span class="font-weight-bold">

                                    {{ $item->alat->nama_alat }}

                                </span>

                            </td>





                            {{-- KATEGORI --}}
                            <td>

                                {{ $item->alat->kategori->nama_kategori }}

                            </td>





                            {{-- JUMLAH --}}
                            <td>

                                {{ $item->jumlah }}

                            </td>





                            {{-- TANGGAL --}}
                            <td>

                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}

                            </td>





                            {{-- AKSI --}}
                            <td>

                                <button
                                    class="btn btn-warning btn-sm px-4"
                                    data-toggle="modal"
                                    data-target="#kembali{{ $item->id }}">

                                    Kembalikan

                                </button>

                            </td>

                        </tr>





                        {{-- ================= MODAL ================= --}}
                        <div class="modal fade"
                            id="kembali{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form action="/Kembalikan-Alat/{{ $item->id }}"
                                        method="POST">

                                        @csrf

                                        {{-- HEADER --}}
                                        <div class="modal-header text-white"
                                            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

                                            <h5>
                                                Konfirmasi Pengembalian
                                            </h5>

                                            <button type="button"
                                                class="close text-white"
                                                data-dismiss="modal">

                                                &times;

                                            </button>

                                        </div>





                                        {{-- BODY --}}
                                        <div class="modal-body text-center py-4">

                                            <h5 class="font-weight-bold">

                                                Ingin mengembalikan alat ini?

                                            </h5>





                                            <p class="text-muted mt-3">

                                                {{ $item->alat->nama_alat }}

                                            </p>

                                        </div>





                                        {{-- FOOTER --}}
                                        <div class="modal-footer border-0">

                                            <button type="button"
                                                class="btn btn-secondary"
                                                data-dismiss="modal">

                                                Batal

                                            </button>





                                            <button class="btn btn-warning px-4">

                                                Ya, Kembalikan

                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted py-4">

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

@endsection