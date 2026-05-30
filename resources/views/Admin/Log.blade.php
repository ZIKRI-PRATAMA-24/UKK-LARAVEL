@extends('Layouts/DashboardLayout')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Log Aktivitas
</h1>

<div class="card shadow border-0">

    <div class="card-header text-white"
        style="background: linear-gradient(180deg, #1f1f1f 10%, #3a3a3a 100%);">

        <h5 class="mb-0">
            Riwayat Aktivitas Pengguna
        </h5>

    </div>

    <div class="card-body p-0">

        <table class="table table-bordered table-hover mb-0">

            <thead style="background-color:#2f3542; color:white;">

                <tr>
                    <th width="70">No</th>
                    <th>Tanggal & Waktu</th>
                    <th>Nama User</th>
                    <th>Role</th>
                    <th>Aktivitas</th>
                </tr>

            </thead>

            <tbody>

                @forelse($log as $l)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $l->created_at->format('d-m-Y H:i:s') }}
                    </td>

                    <td>
                        {{ $l->nama_user }}
                    </td>

                    <td>

                        @if($l->role == 'admin')

                        <span class="badge badge-danger">
                            Admin
                        </span>

                        @elseif($l->role == 'worker')

                        <span class="badge badge-warning">
                            Worker
                        </span>

                        @else

                        <span class="badge badge-success">
                            User
                        </span>

                        @endif

                    </td>

                    <td>
                        {{ $l->aktivitas }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center text-muted">

                        Belum ada aktivitas

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection