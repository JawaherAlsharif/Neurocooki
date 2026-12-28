<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });

        // policy pages: each item line is "title | details"
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('eyebrow', 30);
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('intro_ar')->nullable();
            $table->string('intro_en')->nullable();
            $table->text('items_ar')->nullable();
            $table->text('items_en')->nullable();
            $table->string('notes_title_ar')->nullable();
            $table->string('notes_title_en')->nullable();
            $table->text('notes_ar')->nullable();
            $table->text('notes_en')->nullable();
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 30);
            $table->string('name_ar');
            $table->string('name_en');
            $table->unsignedInteger('min_qty');
            $table->unsignedInteger('max_qty');
            $table->decimal('price_classic', 6, 2);
            $table->decimal('price_filled', 6, 2);
            $table->string('flavors_ar')->nullable();
            $table->string('flavors_en')->nullable();
            $table->string('serving_ar')->nullable();
            $table->string('serving_en')->nullable();
            $table->string('bonus_ar')->nullable();
            $table->string('bonus_en')->nullable();
            $table->text('highlights_ar')->nullable();
            $table->text('highlights_en')->nullable();
            $table->text('requirements_ar')->nullable();
            $table->text('requirements_en')->nullable();
            $table->string('color', 7)->default('#E7A35A');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en');
            $table->text('body_ar');
            $table->text('body_en');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 10)->nullable()->after('is_admin');
            $table->json('permissions')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'permissions']);
        });
        Schema::dropIfExists('terms');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('settings');
    }
};
