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
        Schema::table('installments', function (Blueprint $table) {
            $table->decimal('interest_rate', 5, 2)->default(0)->after('amount');
            $table->decimal('interest_amount', 10, 2)->default(0)->after('interest_rate');
            $table->decimal('total_amount', 10, 2)->default(0)->after('interest_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('installments', function (Blueprint $table) {
            $table->dropColumn(['interest_rate', 'interest_amount', 'total_amount']);
        });
    }
};
