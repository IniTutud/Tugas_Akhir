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
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('nis')->unique();
        $table->string('name');
        $table->string('class_level'); // 10, 11, 12
        $table->string('major'); // RPL, TKJ, DKV, dll
        $table->string('class_number'); // 1, 2, 3, 4
        $table->string('rfid_uid')->unique();

        $table->string('photo_front')->nullable();
        $table->string('photo_right')->nullable();
        $table->string('photo_left')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
