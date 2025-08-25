@extends('layouts.app')

@section('title', 'Edit Data Darah - Sistem Manajemen Darah')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0">Edit Data Darah</h1>
        <p class="text-muted">Perbarui data darah: {{ $blood->donor_name }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('blood.update', $blood) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="donor_name" class="form-label">Nama Donor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('donor_name') is-invalid @enderror" 
                                   id="donor_name" name="donor_name" value="{{ old('donor_name', $blood->donor_name) }}" required>
                            @error('donor_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="blood_type" class="form-label">Golongan Darah <span class="text-danger">*</span></label>
                            <select class="form-select @error('blood_type') is-invalid @enderror" 
                                    id="blood_type" name="blood_type" required>
                                <option value="">Pilih Golongan Darah</option>
                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                                    <option value="{{ $type }}" {{ old('blood_type', $blood->blood_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('blood_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Jumlah (ml) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                   id="quantity" name="quantity" value="{{ old('quantity', $blood->quantity) }}" 
                                   min="100" max="500" required>
                            <div class="form-text">Jumlah dalam milliliter (100-500 ml)</div>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="available" {{ old('status', $blood->status) == 'available' ? 'selected' : '' }}>
                                    Tersedia
                                </option>
                                <option value="used" {{ old('status', $blood->status) == 'used' ? 'selected' : '' }}>
                                    Sudah Digunakan
                                </option>
                                <option value="expired" {{ old('status', $blood->status) == 'expired' ? 'selected' : '' }}>
                                    Expired
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="donation_date" class="form-label">Tanggal Donasi <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('donation_date') is-invalid @enderror" 
                                   id="donation_date" name="donation_date" 
                                   value="{{ old('donation_date', $blood->donation_date->format('Y-m-d')) }}" 
                                   max="{{ date('Y-m-d') }}" required>
                            @error('donation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="expiry_date" class="form-label">Tanggal Kadaluarsa <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                   id="expiry_date" name="expiry_date" 
                                   value="{{ old('expiry_date', $blood->expiry_date->format('Y-m-d')) }}" required>
                            <div class="form-text">Tanggal kadaluarsa darah</div>
                            @error('expiry_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('blood.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection