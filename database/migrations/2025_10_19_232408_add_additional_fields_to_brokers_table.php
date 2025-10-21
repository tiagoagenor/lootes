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
        Schema::table('brokers', function (Blueprint $table) {
            $table->string('cpf', 14)->nullable()->after('name');
            $table->string('rg', 20)->nullable()->after('cpf');
            $table->date('birth_date')->nullable()->after('rg');
            $table->enum('gender', ['M', 'F', 'O'])->nullable()->after('birth_date');
            $table->string('whatsapp', 20)->nullable()->after('phone');
            $table->text('address')->nullable()->after('whatsapp');
            $table->date('hire_date')->nullable()->after('creci');
            $table->decimal('base_salary', 10, 2)->nullable()->after('hire_date');
            $table->decimal('commission_rate', 5, 2)->nullable()->after('base_salary');
            $table->text('notes')->nullable()->after('commission_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brokers', function (Blueprint $table) {
            $table->dropColumn([
                'cpf',
                'rg',
                'birth_date',
                'gender',
                'whatsapp',
                'address',
                'hire_date',
                'base_salary',
                'commission_rate',
                'notes'
            ]);
        });
    }
};
