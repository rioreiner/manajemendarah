@extends('layouts.app')

@section('title', 'Data Darah - Sistem Manajemen Darah')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0">Data Darah</h1>
        <p class="text-muted">Kelola data stok darah</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('blood.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Data
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('blood.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari nama donor..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="blood_type" class="form-select">
                        <option value="">Semua Golongan</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                            <option value="{{ $type }}" {{ request('blood_type') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="used" {{ request('status') == 'used' ? 'selected' : '' }}>Sudah Digunakan</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary flex-grow-1">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('blood.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center stats-card">
            <div class="card-body">
                <h5 class="text-primary">{{ number_format($statistics['total_stock']) }} ml</h5>
                <p class="card-text text-muted mb-0">Total Stok</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center stats-card">
            <div class="card-body">
                <h5 class="text-success">{{ $statistics['total_units'] }}</h5>
                <p class="card-text text-muted mb-0">Unit Tersedia</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center stats-card">
            <div class="card-body">
                <h5 class="text-warning">{{ $statistics['expiring_soon'] }}</h5>
                <p class="card-text text-muted mb-0">Segera Expired</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center stats-card">
            <div class="card-body">
                <h5 class="text-info">{{ $statistics['blood_types']->count() }}</h5>
                <p class="card-text text-muted mb-0">Jenis Golongan</p>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-body">
        @if($bloods->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Donor</th>
                            <th>Golongan</th>
                            <th>Jumlah</th>
                            <th>Tanggal Donasi</th>
                            <th>Tanggal Expired</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bloods as $index => $blood)
                            <tr>
                                <td>{{ $bloods->firstItem() + $index }}</td>
                                <td>{{ $blood->donor_name }}</td>
                                <td>
                                    <span class="badge blood-type-badge bg-danger">{{ $blood->blood_type }}</span>
                                </td>
                                <td>{{ number_format($blood->quantity) }} ml</td>
                                <td>{{ $blood->donation_date->format('d M Y') }}</td>
                                <td>
                                    {{ $blood->expiry_date->format('d M Y') }}
                                    @if($blood->expiry_date->isPast() && $blood->status == 'available')
                                        <br><small class="text-danger">Expired</small>
                                    @elseif($blood->expiry_date->diffInDays(now()) <= 7 && $blood->status == 'available')
                                        <br><small class="text-warning">{{ $blood->expiry_date->diffInDays(now()) }} hari lagi</small>
                                    @endif
                                </td>
                                <td>
                                    @if($blood->status == 'available')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($blood->status == 'used')
                                        <span class="badge bg-secondary">Digunakan</span>
                                    @else
                                        <span class="badge bg-danger">Expired</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('blood.show', $blood) }}" class="btn btn-sm btn-outline-info btn-action">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('blood.edit', $blood) }}" class="btn btn-sm btn-outline-warning btn-action">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('blood.destroy', $blood) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="confirmDelete(event)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $bloods->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-tint fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Tidak ada data darah</h5>
                <p class="text-muted">Belum ada data darah yang tercatat dalam sistem.</p>
                <a href="{{ route('blood.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Tambah Data Darah
                </a>
            </div>
        @endif
    </div>
</div>
@endsection