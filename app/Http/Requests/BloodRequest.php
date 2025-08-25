<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BloodRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'quantity' => 'required|integer|min:100|max:500',
            'donation_date' => 'required|date|before_or_equal:today',
            'expiry_date' => 'required|date|after:donation_date',
            'status' => 'sometimes|in:available,used,expired'
        ];
    }

    public function messages()
    {
        return [
            'donor_name.required' => 'Nama donor harus diisi',
            'blood_type.required' => 'Golongan darah harus dipilih',
            'blood_type.in' => 'Golongan darah tidak valid',
            'quantity.required' => 'Jumlah darah harus diisi',
            'quantity.min' => 'Jumlah minimal 100ml',
            'quantity.max' => 'Jumlah maksimal 500ml',
            'donation_date.required' => 'Tanggal donasi harus diisi',
            'donation_date.before_or_equal' => 'Tanggal donasi tidak boleh di masa depan',
            'expiry_date.required' => 'Tanggal kadaluarsa harus diisi',
            'expiry_date.after' => 'Tanggal kadaluarsa harus setelah tanggal donasi'
        ];
    }
}