<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique();
            $table->string('full_name');
            $table->enum('gender', ['Male', 'Female']);
            $table->date('dob');
            $table->string('nationality')->nullable();
            $table->enum('employee_type', ['Full_time', 'Part_time', 'Contract']);
            $table->enum('status', ['Active', 'Inactive', 'Terminated']);
            $table->string('email')->unique();
            $table->text('address')->nullable();
            $table->string('profile')->nullable(); // Image file
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
