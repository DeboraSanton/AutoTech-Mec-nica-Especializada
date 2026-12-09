
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de proprietários.
     */
    public function up(): void
    {
        Schema::create('owners', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('cpf', 14)->unique();
            $table->string('phone', 20);
            $table->string('email')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Remove a tabela caso seja necessário voltar a migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};
