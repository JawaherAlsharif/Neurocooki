<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// an add-on like "sugar lettering" asks the customer what to write
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('extras', function (Blueprint $table) {
            $table->boolean('asks_text')->default(false)->after('price');
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('note', 30)->nullable()->after('size_code');
        });
    }

    public function down(): void
    {
        Schema::table('extras', fn (Blueprint $table) => $table->dropColumn('asks_text'));
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('note'));
    }
};
