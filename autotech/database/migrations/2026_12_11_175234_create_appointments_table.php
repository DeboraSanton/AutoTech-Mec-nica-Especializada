<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('owner_id')
                ->constrained('owners')
                ->cascadeOnDelete();

            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->cascadeOnDelete();

            $table->date('data_agendamento');
            $table->time('hora_inicio');
            $table->time('hora_fim');

            $table->string('box');
            $table->date('previsao_entrega')->nullable();

            $table->decimal('valor_total', 10, 2)->default(0);

            $table->string('status')->default('pendente');

            $table->text('observacoes')->nullable();

            $table->timestamps();

            $table->index(['data_agendamento', 'box']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
