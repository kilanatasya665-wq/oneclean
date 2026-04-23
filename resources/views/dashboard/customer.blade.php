@extends('adminlte::page')

@section('title', 'Dashboard Customer')

@section('content')

<div class="py-3">

  {{-- Header --}}
  <div class="d-flex justify-content-between mb-3">
    <div>
      <h4 class="mb-0">Dashboard</h4>
      <small class="text-muted">Customer Laundry</small>
    </div>
    <small class="text-muted">{{ \Carbon\Carbon::now()->format('d M Y') }}</small>
  </div>

  {{-- Ringkasan --}}
  @php
    $totalTrx = $transaksis->count();
    $totalBayar = $transaksis->sum('total');
  @endphp

  <div class="row g-3 mb-4">

    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Total Pesanan</div>
        <h4>{{ $totalTrx }}</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Total Pembayaran</div>
        <h4>Rp {{ number_format($totalBayar,0,',','.') }}</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Status Proses</div>
        <h4>{{ $transaksis->where('status','proses')->count() }}</h4>
      </div>
    </div>

  </div>

  {{-- Tombol aksi --}}
  <div class="mb-4">
    <a href="{{ route('customer.transaksi.create') }}" class="btn btn-primary">
      + Buat Pesanan
    </a>
  </div>

  {{-- Riwayat --}}
  <div class="card">
    <div class="card-header">
      <b>Riwayat Pesanan</b>
    </div>

    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>No</th>
            <th>Layanan</th>
            <th>Berat</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>

        <tbody>
          @forelse ($transaksis as $i => $trx)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ optional($trx->service)->nama_layanan }}</td>
            <td>{{ $trx->qty }} kg</td>
            <td>Rp {{ number_format($trx->total,0,',','.') }}</td>
            <td>{{ ucfirst($trx->status) }}</td>
            <td>{{ $trx->created_at->format('d-m-Y') }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada pesanan</td>
          </tr>
          @endforelse
        </tbody>

      </table>
    </div>
  </div>

</div>

@stop