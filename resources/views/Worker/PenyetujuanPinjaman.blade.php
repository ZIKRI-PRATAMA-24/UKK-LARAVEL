@extends('Layouts.DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800">
            Penyetujuan Pinjaman
        </h3>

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

                            <th>User</th>
                            <th>Alat</th>
                            <th>Jumlah</th>
                            <th>Alasan</th>
                            <th>Tanggal Kembali</th>
                            <th width="200">
                                Aksi
                            </th>

                        </tr>

                    </thead>





                    {{-- BODY --}}
                    <tbody>

                        @forelse($data as $item)

                        <tr>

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

                                {{ $item->tanggal_kembali }}

                            </td>





                            {{-- AKSI --}}
                            <td>

                                <form action="/Approve/{{ $item->id }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf

                                    <button class="btn btn-success btn-sm">

                                        Terima

                                    </button>

                                </form>





                                <form action="/Reject/{{ $item->id }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf

                                    <button class="btn btn-danger btn-sm">

                                        Tolak

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted py-4">

                                Belum ada pengajuan peminjaman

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