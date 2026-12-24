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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('queue_id')->unique()->constrained('queues')->cascadeOnDelete();
            $table->text('main_complaint');
            $table->string('duration', 30);
            $table->json('symptoms')->nullable();
            $table->tinyInteger('severity')->comment('Skala 1-10');
            $table->text('history')->nullable();
            $table->text('allergies')->nullable();
            $table->text('medications')->nullable();
            $table->timestamp('consent_at')->comment('Waktu persetujuan pasien');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
