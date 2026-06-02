@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')
@section('page_title', 'Kelola Pembayaran')

@section('content')

<div class="table-card">

    <div class="table-header">
        <div class="table-title">Daftar Pembayaran</div>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Kost</th>
                <th>Metode</th>
                <th>Bukti Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($pembayarans as $p)
            <tr>
                <td>{{ $p->booking->user->name ?? '-' }}</td>
                <td>{{ $p->booking->kost->nama_kost ?? '-' }}</td>
                <td>
                    <span style="font-weight: 500; font-size: 13px;">
                        {{ $p->metode_pembayaran ?? 'Virtual Account' }}
                    </span>
                </td>

                <td>
                    @if($p->bukti_pembayaran)
                        <a href="{{ asset('storage/'.$p->bukti_pembayaran) }}" target="_blank">
                            <img src="{{ asset('storage/'.$p->bukti_pembayaran) }}"
                                 width="70" style="border-radius:6px; cursor:pointer;">
                        </a>
                    @else
                        <span style="color:#9ca3af;">-</span>
                    @endif
                </td>

                <td>
                    <span class="badge-status {{ $p->status }}">
                        {{ ucfirst($p->status) }}
                    </span>
                </td>

                <td>
                    @if($p->status === 'pending' || $p->status === 'menunggu')
                        <a href="{{ route('admin.pembayaran.update', [$p->id, 'valid']) }}"
                           class="btn-action btn-approve"
                           title="Validasi">✔</a>
                        <a href="{{ route('admin.pembayaran.update', [$p->id, 'ditolak']) }}"
                           class="btn-action btn-reject"
                           title="Tolak">✖</a>
                    @endif
                    <button class="btn-action delete"
                        onclick="confirmDelete('{{ route('admin.pembayaran.destroy', $p->id) }}', 'pembayaran ini')"
                        title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="table-empty">Belum ada data pembayaran</td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

@endsection