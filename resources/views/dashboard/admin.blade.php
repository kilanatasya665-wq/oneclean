@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content')

<div class="py-3">

  {{-- Header --}}
  <div class="d-flex justify-content-between mb-4">
    <div>
      <h4 class="mb-0">Dashboard</h4>
      <small class="text-muted">Admin Panel</small>
    </div>
    <small class="text-muted">
      {{ \Carbon\Carbon::now()->format('d M Y') }}
    </small>
  </div>

  {{-- Statistik --}}
  <div class="row g-3 mb-4">

    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Total Transaksi</div>
        <h4>{{ \App\Models\Transaksi::count() }}</h4>
      </div>
    </div>


    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Total User</div>
        <h4>{{ \App\Models\User::count() }}</h4>
      </div>
    </div>

  </div>

  

  {{-- Notifikasi --}}
  <div class="card mb-4">
    <div class="card-header">
      <b>Transaksi Terbaru</b>
    </div>

    <div class="card-body p-2">

      @php
        $notifs = \App\Models\Transaksi::with('service')
          ->latest()
          ->take(5)
          ->get();
      @endphp

      @forelse($notifs as $n)
        <div class="border-bottom py-2">
          <div class="d-flex justify-content-between">
            <b>{{ optional($n->service)->nama_layanan ?? 'Transaksi' }}</b>
            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
          </div>

          <small class="text-muted">
            Rp {{ number_format($n->total,0,',','.') }} • {{ ucfirst($n->status) }}
          </small>
        </div>
      @empty
        <div class="text-center text-muted p-3">Tidak ada data</div>
      @endforelse

    </div>
  </div>

</div>

@stop