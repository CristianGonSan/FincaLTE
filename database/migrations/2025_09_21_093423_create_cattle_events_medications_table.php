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
        Schema::create('cattle_events_medications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cattle_event_id')
                ->constrained('cattle_events')
                ->cascadeOnDelete();

            $table->foreignId('medication_id')
                ->nullable()
                ->constrained('medications')
                ->nullOnDelete();

            $table->decimal('dose_amount', 8, 3)->nullable();
            $table->string('dose_unit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cattle_events_medications');
    }
};
