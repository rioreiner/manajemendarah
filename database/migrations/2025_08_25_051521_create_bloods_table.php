<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bloods', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->enum('blood_type', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']);
            $table->integer('quantity'); // dalam ml
            $table->date('donation_date');
            $table->date('expiry_date');
            $table->enum('status', ['available', 'used', 'expired'])->default('available');
            $table->timestamps();

            $table->index(['blood_type', 'status']);
            $table->index('expiry_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bloods');
    }
};