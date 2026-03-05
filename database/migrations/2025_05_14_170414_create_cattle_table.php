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
        Schema::create('cattle', function (Blueprint $table) {
            $table->id();

            // Identificación
            $table->string('name')->nullable(); // Nombre opcional del animal
            $table->string('ear_tag', 64)->nullable()->unique(); // Número oficial (gobierno)
            $table->string('internal_tag', 64)->nullable()->unique(); // Número interno (finca)

            // Información biológica
            $table->enum('sex', ['male', 'female']);
            $table->date('birth_date')->nullable();
            $table->date('entry_date')->nullable(); // Fecha de ingreso a la finca
            $table->decimal('current_weight', 7, 3);

            $table->text('notes')->nullable();

            //Estados. Las banderas le son utiles al usuario, pero precindibles para el funcionamiento del sistema.
            $table->string('cattle_status', 64)->default('available')->index(); //Necesario para el control y filtrado del sistema
            $table->string('reproductive_status', 64)->default('empty')->index(); //Bandera
            $table->string('health_status', 64)->default('healthy')->index(); //Bandera
            $table->string('zootechnical_category', 64)->index(); //Bandera
            $table->string('horns_status', 64)->default('horned')->index(); //Bandera
            $table->string('purpose', 64)->default('other')->index(); // Propósito del animal (leche, carne, reproducción, etc.)
            $table->string('conception_method', 64)->default('natural')->index(); //Bandera

            $table->boolean('on_farm')->default(true); //Bandera

            //$table->boolean('is_lactating')->default(false);

            // Relaciones genealógicas y de raza

            $table->foreignId('breed_id')
                ->nullable()
                ->constrained('breeds')
                ->nullOnDelete();

            $table->foreignId('father_id')
                ->nullable()
                ->constrained('cattle')
                ->nullOnDelete();

            $table->foreignId('mother_id')
                ->nullable()
                ->constrained('cattle')
                ->nullOnDelete();

            // Metadatos del sistema
            $table->timestamp('disabled_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cattle');
    }
};
