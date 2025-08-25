@extends('layouts.app')

@section('title', 'Tambah Data Darah - Sistem Manajemen Darah')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="h3 mb-0">Tambah Data Darah</h1>
        <p class="text-muted">Tambahkan data darah baru ke sistem</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('blood.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="donor_name" class="form-label">Nama Donor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('donor_name') is-invalid @enderror" 
                                   id="donor_name" name="donor_name" value="{{ old('donor_name') }}" required>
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
                                    <option value="{{ $type }}" {{ old('blood_type') == $type ? 'selected' : '' }}>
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
                                   id="quantity" name="quantity" value="{{ old('quantity') }}" 
                                   min="100" max="500" required>
                            <div class="form-text">Jumlah dalam milliliter (100-500 ml)</div>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="donation_date" class="form-label">Tanggal Donasi <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('donation_date') is-invalid @enderror" 
                                   id="donation_date" name="donation_date" value="{{ old('donation_date') }}" 
                                   max="{{ date('Y-m-d') }}" required>
                            @error('donation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="expiry_date" class="form-label">Tanggal Kadaluarsa <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                               id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" required>
                        <div class="form-text">Biasanya 35-42 hari dari tanggal donasi</div>
                        @error('expiry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('blood.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto calculate expiry date (35 days from donation date)
document.getElementById('donation_date').addEventListener('change', function() {
    const donationDate = new Date(this.value);
    if (donationDate) {
        const expiryDate = new Date(donationDate);
        expiryDate.setDate(expiryDate.getDate() + 35);
        
        const year = expiryDate.getFullYear();
        const month = String(expiryDate.getMonth() + 1).padStart(2, '0');
        const day = String(expiryDate.getDate()).padStart(2, '0');
        
        document.getElementById('expiry_date').value = `${year}-${month}-${day}`;
    }
});
</script>
@endpush