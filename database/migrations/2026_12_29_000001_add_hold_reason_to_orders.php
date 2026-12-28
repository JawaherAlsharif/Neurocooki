<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// an order can be put on hold when its transfer receipt has a problem
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('hold_reason', 20)->nullable()->after('status');
            $table->string('hold_note', 300)->nullable()->after('hold_reason');
            $table->timestamp('held_at')->nullable()->after('hold_note');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['hold_reason', 'hold_note', 'held_at']);
        });
    }
};
