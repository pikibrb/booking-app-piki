@extends('layouts.app')

@section('title','Dashboard Booking')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">📅 Daftar Jadwal Booking</h1>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Id</th>
                        <th>Nama Penyewa</th>
                        <th>Kategori Lapangan </th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status Booking</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->customer_name }}</td>
                        <td>{{ $item->subField->field->name ?? '-' }}</td>
                        <td>{{ $item->subField->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->booking_date)->format('d/m/Y') }}</td>
                        <td>{{ $item->start_time }} - {{ $item->end_time }}</td>

                        {{-- Status Booking --}}
                        <td>
                            @if($item->status === 'confirmed')
                            <span class="badge bg-success">Dikonfirmasi</span>
                            @elseif($item->status === 'pending')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif($item->status === 'cancelled')
                            <span class="badge bg-danger">Dibatalkan</span>
                            @else
                            <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                            @endif
                        </td>

                        {{-- Status Pembayaran --}}
                        <td>
                            @if($item->payment_status === 'paid')
                            <span class="badge bg-success">Lunas</span>
                            @elseif($item->payment_status === 'partial')
                            <span class="badge bg-warning text-dark">Sebagian</span>
                            @else
                            <span class="badge bg-danger">Belum Bayar</span>
                            @endif
                        </td>

                        <td>
                            <!-- Tombol Lihat Detail -->
                            <button class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#detailModal{{ $item->id }}">
                                🔍 Detail
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Detail -->
                    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">📋 Detail Booking</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <ul class="list-group">
                                        <li class="list-group-item"><strong>Nama Penyewa:</strong> {{ $item->customer_name }}</li>
                                        <li class="list-group-item"><strong>Kategori:</strong> {{ $item->subField->field->name ?? '-' }}</li>
                                        <li class="list-group-item"><strong>Lapangan:</strong> {{ $item->subField->name ?? '-' }}</li>
                                        <li class="list-group-item"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($item->booking_date)->translatedFormat('d F Y') }}</li>
                                        <li class="list-group-item"><strong>Jam:</strong> {{ $item->start_time }} - {{ $item->end_time }}</li>
                                        <li class="list-group-item"><strong>Status Booking:</strong>
                                            @if($item->status === 'confirmed')
                                            <span class="badge bg-success">Dikonfirmasi</span>
                                            @elseif($item->status === 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($item->status === 'cancelled')
                                            <span class="badge bg-danger">Dibatalkan</span>
                                            @else
                                            <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                            @endif
                                        </li>
                                        <li class="list-group-item"><strong>Status Pembayaran:</strong>
                                            @if($item->payment_status === 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                            @elseif($item->payment_status === 'partial')
                                            <span class="badge bg-warning text-dark">Sebagian</span>
                                            @else
                                            <span class="badge bg-danger">Belum Bayar</span>
                                            @endif
                                        </li>
                                        <li class="list-group-item"><strong>Jumlah Pembayaran:</strong> Rp {{ number_format($item->payment_amount ?? 0, 0, ',', '.') }}</li>
                                        <li class="list-group-item"><strong>Metode Pembayaran:</strong> {{ $item->payment_method ?? '-' }}</li>
                                        <li class="list-group-item"><strong>Referensi Pembayaran:</strong> {{ $item->payment_reference ?? '-' }}</li>
                                    </ul>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">Belum ada jadwal booking</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <a href="{{ route('jadwal.export') }}" class="btn btn-success mt-3 disabled">📤 Export menjadi Excell</a>*Under Development
        </div>
    </div>
</div>
@endsection