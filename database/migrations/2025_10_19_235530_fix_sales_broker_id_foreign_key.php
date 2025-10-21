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
        Schema::table('sales', function (Blueprint $table) {
            // Remover a chave estrangeira antiga
            $table->dropForeign(['broker_id']);

            // Adicionar a nova chave estrangeira para users
            $table->foreign('broker_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Remover a chave estrangeira para users
            $table->dropForeign(['broker_id']);

            // Restaurar a chave estrangeira antiga para brokers
            $table->foreign('broker_id')->references('id')->on('brokers')->onDelete('cascade');
        });
    }
};
