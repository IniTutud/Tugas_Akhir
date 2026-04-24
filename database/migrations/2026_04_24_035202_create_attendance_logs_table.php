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
    Schema::create('attendance_logs', function (Blueprint $table) {
        $table->id();

        $table->foreignId('student_id')->constrained('students')->onDelete('cascade');

        $table->date('attendance_date');
        $table->time('attendance_time');

        $table->string('status'); 
        // Hadir, Ditolak, RFID Tidak Terdaftar, Wajah Tidak Cocok

        $table->string('captured_front')->nullable();
        $table->string('captured_right')->nullable();
        $table->string('captured_left')->nullable();

        $table->float('match_score_front')->nullable();
        $table->float('match_score_right')->nullable();
        $table->float('match_score_left')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};
