<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Admin-editable content: the Treasures catalogue and the Journal.
 * Copy that differs per language lives in the `content` JSON column, keyed by locale:
 * {"en": {...all fields...}, "pt": {...only the fields that are translated...}}.
 * Fill them from the config files with `php artisan sildel:import-content`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treasures', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('published')->default(true);
            $table->string('category', 40);
            $table->string('type', 40)->nullable();
            $table->string('family', 60)->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('exclusive')->default(false);
            $table->boolean('origin')->default(false);
            $table->string('tag_tone', 20)->nullable();
            $table->json('care')->nullable();
            $table->json('photos')->nullable();
            $table->json('content');
            $table->timestamps();
        });

        Schema::create('journal_articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->date('date')->index();
            $table->boolean('published')->default(true);
            $table->string('image', 255)->nullable();
            $table->json('content');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treasures');
        Schema::dropIfExists('journal_articles');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
