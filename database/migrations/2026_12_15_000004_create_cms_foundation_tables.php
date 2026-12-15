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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 191)->unique('uq_pages_slug');
            $table->string('title', 191);
            $table->longText('body');
            $table->string('status', 191)->default('draft');
            $table->dateTime('published_at', 6)->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->index(['status', 'published_at'], 'ix_pages_status_published_at');
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('slug', 191)->unique('uq_articles_slug');
            $table->string('title', 191);
            $table->longText('body');
            $table->string('status', 191)->default('draft');
            $table->dateTime('published_at', 6)->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->index(['status', 'published_at'], 'ix_articles_status_published_at');
            $table->index('author_id', 'ix_articles_author_id');
        });

        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->nullable()->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('disk', 191);
            $table->string('path', 191);
            $table->string('mime', 191);
            $table->unsignedBigInteger('size_bytes');
            $table->char('sha256', 64);
            $table->string('visibility', 191)->default('private');
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['disk', 'path'], 'uq_media_files_disk_path');
            $table->index('owner_id', 'ix_media_files_owner_id');
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media_files')->restrictOnDelete()->restrictOnUpdate();
            $table->string('title', 191);
            $table->longText('target_url')->nullable();
            $table->dateTime('start_at', 6);
            $table->dateTime('end_at', 6);
            $table->string('status', 191)->default('draft');
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->index(['status', 'start_at', 'end_at'], 'ix_banners_status_start_at_end_at');
            $table->index('media_id', 'ix_banners_media_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
        Schema::dropIfExists('media_files');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('pages');
    }
};
