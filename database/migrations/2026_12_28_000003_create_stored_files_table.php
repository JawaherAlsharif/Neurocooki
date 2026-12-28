<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// uploaded files kept in the database (only used when FILES_IN_DATABASE=true)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stored_files', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 20);
            $table->string('path');
            $table->longText('contents');
            $table->string('mime')->nullable();
            $table->unsignedInteger('size')->default(0);
            $table->timestamp('updated_at')->nullable();
            $table->unique(['disk', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stored_files');
    }
};
