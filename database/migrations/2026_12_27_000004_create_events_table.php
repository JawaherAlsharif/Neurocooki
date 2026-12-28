<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('number');
            $table->string('symbol', 3);
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('group'); // uni, fair, team
            $table->string('color', 7)->default('#844F3F');
            // position in the periodic table grid
            $table->unsignedTinyInteger('col');
            $table->unsignedTinyInteger('row');
            $table->string('host_ar')->nullable();
            $table->string('host_en')->nullable();
            $table->string('place_ar')->nullable();
            $table->string('place_en')->nullable();
            $table->string('served_ar')->nullable();
            $table->string('served_en')->nullable();
            $table->string('note_ar')->nullable();
            $table->string('note_en')->nullable();
            $table->date('held_on')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
