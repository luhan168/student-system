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
        Schema::create('tbl_study', function (Blueprint $table) {
            $table->unsignedBigInteger('StuID');
            $table->unsignedBigInteger('SubID');

            $table->decimal('TotalMidterm', 5, 2)->nullable();
            $table->decimal('FinalScore', 5, 2)->nullable();
            $table->string('Remark', 100)->nullable();

            $table->primary(['StuID', 'SubID']);

            $table->foreign('StuID')
                ->references('StuID')
                ->on('tbl_student')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('SubID')
                ->references('SubID')
                ->on('tbl_subject')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_study');
    }
};
