@extends('Layouts.DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800">
            Monitoring Pengembalian
        </h3>

    </div>





    <div class="card shadow border-0">

        {{-- HEADER --}}
        <div class="card-header text-white py-3"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

            <h5 class="mb-0">
                Status Pengembalian Alat
            </h5>

        </div>





        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0 text-center">

                    <thead style="background:#2f3542; color:white;">

                        <tr>

                            <th width="70">No</th>

                            <th>
                                User
                            </th>

                            <th>
                                Nama Alat
                            </th>

                            <th>
                                Jumlah
                            </th>

                            <th>
                                Tanggal Kembali
                            </th>

                            <th width="180">
                                Status
                            </th>

                        </tr>

                    </thead>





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
                                        width="40"
                                        class="rounded-circle mr-2">

                                    {{ $item->peminjaman->user->name }}

                                </div>

                            </td>





                            {{-- ALAT --}}
                            <td>

                                {{ $item->peminjaman->alat->nama_alat }}

                            </td>





                            {{-- JUMLAH --}}
                            <td>

                                {{ $item->peminjaman->jumlah }}

                            </td>





                            {{-- TANGGAL --}}
                            <td>

                                {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y') }}

                            </td>





                            {{-- STATUS --}}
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

                        </tr>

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

@endsection