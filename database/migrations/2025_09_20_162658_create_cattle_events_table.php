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
        Schema::create('cattle_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cattle_id')
                ->constrained('cattle')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title')->nullable();
            $table->string('event_type', 64)->index();
            $table->dateTime('event_date');

            $table->text('notes')->nullable();

            //Manipulado por el sistema
            $table->json('data')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cattle_events');
    }
};
