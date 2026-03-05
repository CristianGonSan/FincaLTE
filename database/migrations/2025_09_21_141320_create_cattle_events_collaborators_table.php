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
        Schema::create('cattle_events_collaborators', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cattle_event_id')
                ->constrained('cattle_events')
                ->cascadeOnDelete();

            $table->foreignId('collaborator_id')
                ->nullable()
                ->constrained('collaborators')
                ->nullOnDelete();

            $table->string('role_in_activity')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cattle_events_collaborators');
    }
};
