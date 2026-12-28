<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('message'); // message or photo
            $table->text('body_ar');
            $table->text('body_en')->nullable();
            $table->string('source_ar')->nullable();
            $table->string('source_en')->nullable();
            $table->string('image')->nullable();
            $table->string('color', 7)->default('#FFE07A');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
