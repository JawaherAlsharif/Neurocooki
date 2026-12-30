<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// the store's existing "sugar lettering" add-on should ask what to write
return new class extends Migration
{
    public function up(): void
    {
        DB::table('extras')->where('name_en', 'Sugar lettering')->update(['asks_text' => true]);
    }

    public function down(): void
    {
        DB::table('extras')->where('name_en', 'Sugar lettering')->update(['asks_text' => false]);
    }
};
