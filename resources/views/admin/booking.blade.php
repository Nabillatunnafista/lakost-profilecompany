@extends('layouts.admin')

@section('title', 'Kelola Booking')
@section('page_title', 'Kelola Booking')

@section('content')

<div class="table-card">

    <div class="table-header">
        <div class="table-title">Daftar Booking</div>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Kost</th>
                <th>Tanggal Booking</th>
                <th>Durasi</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($bookings as $b)
            <tr>
                <td>{{ $b->user->username ?? '-' }}</td>
                <td>{{ $b->kost->nama_kost ?? '-' }}</td>
                <td>{{ $b->tanggal_booking }}</td>
                <td>{{ $b->durasi_bulan ?? 1 }} bulan</td>
                <td>
                    @if($b->total)
                        Rp {{ number_format($b->total, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>

                <td>
                    <span class="badge-status {{ $b->status }}">
                        {{ ucfirst($b->status) }}
                    </span>
                </td>

                <td>
                    @if($b->status === 'pending')
                        <a href="{{ route('admin.booking.update', [$b->id, 'disetujui']) }}"
                           class="btn-action btn-approve"
                           title="Setujui">✔</a>
                        <a href="{{ route('admin.booking.update', [$b->id, 'ditolak']) }}"
                           class="btn-action btn-reject"
                           title="Tolak">✖</a>
                    @endif
                    <button class="btn-action delete"
                        onclick="confirmDelete('{{ route('admin.booking.destroy', $b->id) }}', 'booking ini')"
                        title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="table-empty">Belum ada data booking</td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

@endsection
