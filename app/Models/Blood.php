<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Blood extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_name',
        'blood_type',
        'quantity',
        'donation_date',
        'expiry_date',
        'status'
    ];

    protected $dates = [
        'donation_date',
        'expiry_date'
    ];

    // Accessor untuk format tanggal
    public function getDonationDateAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function getExpiryDateAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }

    // Scope untuk darah yang masih valid
    public function scopeValid($query)
    {
        return $query->where('expiry_date', '>', now())
                    ->where('status', 'available');
    }

    // Scope untuk darah yang akan expired
    public function scopeExpiringSoon($query)
    {
        return $query->whereBetween('expiry_date', [now(), now()->addDays(7)])
                    ->where('status', 'available');
    }

    // Check apakah darah sudah expired
    public function isExpired()
    {
        return $this->expiry_date < now();
    }

    // Get status color untuk UI
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case 'available':
                return $this->isExpired() ? 'warning' : 'success';
            case 'used':
                return 'secondary';
            case 'expired':
                return 'danger';
            default:
                return 'primary';
        }
    }
}