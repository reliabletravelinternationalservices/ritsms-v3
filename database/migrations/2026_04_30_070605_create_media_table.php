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

        Schema::create('media', function (Blueprint $table) {
            $table->id();

            // Identity
            $table->uuid('uuid')->unique();

            // Polymorphic relationship
            $table->morphs('mediable');

            // File information
            $table->string('name')->nullable();
            $table->string('file_name');
            $table->string('original_name');

            $table->string('mime_type', 127);
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('size');

            // Original file information
            $table->string('original_mime_type', 127)->nullable();
            $table->string('original_extension', 20)->nullable();
            $table->unsignedBigInteger('original_size')->nullable();

            // Storage
            $table->string('disk', 50)->default('local');
            $table->text('path');

            // Media metadata
            $table->string('collection', 100)->default('default');
            $table->string('alt_text')->nullable();

            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();

            // Management
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['collection', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
