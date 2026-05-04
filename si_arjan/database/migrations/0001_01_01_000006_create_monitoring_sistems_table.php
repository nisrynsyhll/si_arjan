<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_sistems', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_monitoring');
            $table->string('kondisi_sistem');
            $table->text('keterangan')->nullable();
            $table->foreignId('update_status_id')->constrained('update_statuses')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_sistems');
    }
};
