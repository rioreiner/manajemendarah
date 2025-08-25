@extends('layouts.app')

@section('title', 'Detail Data Darah - Sistem Manajemen Darah')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0">Detail Data Darah</h1>
        <p class="text-muted">Informasi lengkap data darah</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('blood.edit', $blood) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        <a href="{{ route('blood.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Darah</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Nama Donor</h6>
                        <p class="h5">{{ $blood->donor_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Golongan Darah</h6>
                        <p><span class="badge blood-type-badge bg-danger fs-6">{{ $blood->blood_type }}</span></p>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Jumlah Darah</h6>
                        <p class="h5">{{ number_format($blood->quantity) }} ml</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Status</h6>
                        <p>
                            @if($blood->status == 'available')
                                @if($blood->isExpired())
                                    <span class="badge bg-danger fs-6">Expired</span>
                                @else
                                    <span class="badge bg-success fs-6">Tersedia</span>
                                @endif
                            @elseif($blood->status == 'used')
                                <span class="badge bg-secondary fs-6">Sudah Digunakan</span>
                            @else
                                <span class="badge bg-danger fs-6">Expired</span>
                            @endif
                        </p>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Tanggal Donasi</h6>
                        <p>{{ $blood->donation_date->format('d F Y') }}</p>
                        <small class="text-muted">{{ $blood->donation_date->diffForHumans() }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Tanggal Kadaluarsa</h6>
                        <p>{{ $blood->expiry_date->format('d F Y') }}</p>
                        @if($blood->expiry_date->isPast())
                            <small class="text-danger">Sudah expired {{ $blood->expiry_date->diffForHumans() }}</small>
                        @else
                            <small class="text-success">{{ $blood->expiry_date->diffForHumans() }}</small>
                        @endif
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Tanggal Input</h6>
                        <p>{{ $blood->created_at->format('d F Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Terakhir Update</h6>
                        <p>{{ $blood->updated_at->format('d F Y H:i') }}</p>
                    </div>
                </div>
                
                @if($blood->expiry_date->diffInDays(now()) <= 7 && $blood->status == 'available' && !$blood->isExpired())
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan:</strong> Darah ini akan expired dalam {{ $blood->expiry_date->diffInDays(now()) }} hari!
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection