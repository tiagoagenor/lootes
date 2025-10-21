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
        Schema::table('users', function (Blueprint $table) {
            $table->string('cpf', 14)->nullable()->after('role');
            $table->string('rg', 20)->nullable()->after('cpf');
            $table->date('birth_date')->nullable()->after('rg');
            $table->enum('gender', ['M', 'F', 'O'])->nullable()->after('birth_date');
            $table->string('phone', 20)->nullable()->after('gender');
            $table->string('whatsapp', 20)->nullable()->after('phone');
            $table->text('address')->nullable()->after('whatsapp');
            $table->string('creci', 255)->nullable()->after('address');
            $table->date('hire_date')->nullable()->after('creci');
            $table->decimal('base_salary', 10, 2)->nullable()->after('hire_date');
            $table->decimal('commission_rate', 5, 2)->nullable()->after('base_salary');
            $table->text('notes')->nullable()->after('commission_rate');
            $table->boolean('is_active')->default(true)->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'cpf',
                'rg',
                'birth_date',
                'gender',
                'phone',
                'whatsapp',
                'address',
                'creci',
                'hire_date',
                'base_salary',
                'commission_rate',
                'notes',
                'is_active'
            ]);
        });
    }
};
