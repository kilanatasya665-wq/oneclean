@extends('adminlte::page')

@section('title', 'Dashboard Super Admin')

@section('content')

<div class="py-3">

  {{-- Header --}}
  <div class="d-flex justify-content-between mb-3">
    <div>
      <h4 class="mb-0">Dashboard</h4>
      <small class="text-muted">Super Admin</small>
    </div>
    <small class="text-muted">{{ \Carbon\Carbon::now()->format('d M Y') }}</small>
  </div>

  {{-- Statistik --}}
  <div class="row g-3 mb-4">

    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Total User</div>
        <h4>{{ \App\Models\User::count() }}</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Total Transaksi</div>
        <h4>{{ \App\Models\Transaksi::count() }}</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-3">
        <div class="text-muted">Total Customer</div>
        <h4>{{ \App\Models\Customer::count() }}</h4>
      </div>
    </div>

  </div>

  {{-- Menu --}}
  <div class="card">
    <div class="card-header">
      <b>Menu</b>
    </div>

    <div class="list-group list-group-flush">

      <a href="{{ route('user.index') }}" class="list-group-item">Kelola User</a>
      <a href="{{ route('customer.index') }}" class="list-group-item">Kelola Customer</a>
      <a href="{{ route('service.index') }}" class="list-group-item">Kelola Service</a>
      <a href="{{ route('transaksi.index') }}" class="list-group-item">Kelola Transaksi</a>
      <a href="{{ route('member.index') }}" class="list-group-item">Kelola Member</a>
      <a href="{{ route('laporan.index') }}" class="list-group-item">Laporan</a>

    </div>
  </div>

</div>

@stop