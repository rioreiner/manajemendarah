@extends('layouts.app')

@section('title', 'Dashboard - Sistem Manajemen Darah')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-muted">Ringkasan stok darah dan aktivitas terkini</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-1">Total Stok</h6>
                        <h3 class="mb-0">{{ number_format($statistics['total_stock']) }} ml</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tint fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-1">Unit Tersedia</h6>
                        <h3 class="mb-0">{{ $statistics['total_units'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-secondary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-1">Sudah Digunakan</h6>
                        <h3 class="mb-0">{{ $statistics['used_units'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-check fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title mb-1">Segera Expired</h6>
                        <h3 class="mb-0">{{ $statistics['expiring_soon'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Blood Types Chart -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Stok per Golongan Darah</h5>
            </div>
            <div class="card-body">
                @if($statistics['blood_types']->count() > 0)
                    @foreach($statistics['blood_types'] as $bloodType)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="badge blood-type-badge bg-danger">{{ $bloodType->blood_type }}</span>
                                <span class="ms-2">{{ $bloodType->count }} unit</span>
                            </div>
                            <div>
                                <strong>{{ number_format($bloodType->total) }} ml</strong>
                            </div>
                        </div>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: {{ ($bloodType->total / $statistics['total_stock']) * 100 }}%"></div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Belum ada stok darah tersedia</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Donations -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Donasi Terbaru</h5>
                <a href="{{ route('blood.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($recent_donations->count() > 0)
                    @foreach($recent_donations as $donation)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <div>
                                <strong>{{ $donation->donor_name }}</strong><br>
                                <small class="text-muted">
                                    <span class="badge bg-danger">{{ $donation->blood_type }}</span>
                                    {{ $donation->quantity }} ml
                                </small>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">{{ $donation->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Belum ada donasi tercatat</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Expiring Blood Alert -->
@if($expiring_bloods->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Peringatan: Darah Segera Expired
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Donor</th>
                                <th>Golongan</th>
                                <th>Jumlah</th>
                                <th>Tanggal Expired</th>
                                <th>Sisa Hari</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiring_bloods as $blood)
                            <tr>
                                <td>{{ $blood->donor_name }}</td>
                                <td><span class="badge bg-danger">{{ $blood->blood_type }}</span></td>
                                <td>{{ $blood->quantity }} ml</td>
                                <td>{{ $blood->expiry_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-warning">
                                        {{ $blood->expiry_date->diffInDays(now()) }} hari
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection