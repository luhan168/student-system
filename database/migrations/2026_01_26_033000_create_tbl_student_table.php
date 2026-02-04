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
        Schema::create('tbl_student', function (Blueprint $table) {
            $table->id('StuID');
            $table->string('StuName', 100);
            $table->enum('Gender', ['Male', 'Female']);
            $table->date('DOB')->nullable();
            $table->string('POB', 100)->nullable();
            $table->string('Address', 255)->nullable();
            $table->string('Phone', 20)->nullable();
            $table->string('Email', 100)->nullable();
            $table->string('Photo', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_student');
    }
};
