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
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->restrictOnDelete();
            $table->date('visit_date');
            $table->uuid('token')->unique()->comment('UUID untuk tautan pasien');
            $table->enum('source', ['online', 'loket'])->default('online');
            $table->smallInteger('number')->nullable()->comment('Kosong sebelum disetujui dokter');
            $table->enum('status', [
                'menunggu_verifikasi',
                'perlu_info',
                'diarahkan_igd',
                'menunggu',
                'dipanggil',
                'dilewati',
                'selesai',
                'batal',
            ])->default('menunggu_verifikasi');
            $table->timestamp('called_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->unique(['schedule_id', 'visit_date', 'number'], 'uq_queues_schedule_date_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
