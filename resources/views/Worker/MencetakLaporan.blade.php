@extends('Layouts.DashboardLayout')

@section('content')

<div class="container-fluid">

    {{-- TITLE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0 text-gray-800">
            Laporan Aktivitas
        </h3>

    </div>





    {{-- CARD --}}
    <div class="card shadow mb-4 border-0">

        {{-- HEADER --}}
        <div class="card-header text-white py-3"
            style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

            <h5 class="mb-0">
                Riwayat Aktivitas User & Worker
            </h5>

        </div>





        {{-- BODY --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover text-center mb-0">

                    {{-- HEAD --}}
                    <thead style="background:#2f3542; color:white;">

                        <tr>

                            <th width="70">
                                No
                            </th>

                            <th>
                                User
                            </th>

                            <th width="120">
                                Role
                            </th>

                            <th>
                                Aktivitas
                            </th>

                            <th width="200">
                                Tanggal & Waktu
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





                            {{-- PROFILE + NAMA --}}
                            <td>

                                <div class="d-flex align-items-center">

                                    {{-- FOTO --}}
                                    @if($item->profile)

                                    <img
                                        src="{{ asset('storage/' . $item->profile) }}"
                                        width="45"
                                        height="45"
                                        class="rounded-circle mr-3"
                                        style="object-fit:cover;">

                                    @else

                                    <img
                                        src="{{ asset('assets/img/undraw_profile.svg') }}"
                                        width="45"
                                        height="45"
                                        class="rounded-circle mr-3">

                                    @endif





                                    {{-- NAMA --}}
                                    <span class="font-weight-bold">

                                        {{ $item->nama_user }}

                                    </span>

                                </div>

                            </td>





                            {{-- ROLE --}}
                            <td>

                                @if($item->role == 'worker')

                                <span class="badge badge-warning px-3 py-2">

                                    Worker

                                </span>

                                @else

                                <span class="badge badge-success px-3 py-2">

                                    User

                                </span>

                                @endif

                            </td>





                            {{-- AKTIVITAS --}}
                            <td class="text-left">

                                {{ $item->aktivitas }}

                            </td>





                            {{-- WAKTU --}}
                            <td>

                                {{ $item->created_at->format('d-m-Y H:i:s') }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5"
                                class="text-muted py-4">

                                Belum ada laporan aktivitas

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