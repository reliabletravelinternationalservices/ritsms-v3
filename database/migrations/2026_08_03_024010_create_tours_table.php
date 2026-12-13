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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('description')->nullable();

            $table->enum('state', ['draft', 'published', 'archived'])->default('draft');
            $table->enum('visibility', ['public', 'private'])->default('private');

            $table->enum('category', ['domestic', 'inbound', 'outbound'])->nullable();
            $table->enum('itinerary_type', ['round_trip', 'tri_city', 'multi_city', 'one_way'])->nullable();
            $table->enum('tour_type', ['regular', 'private', 'custom', 'group'])->nullable();
            $table->unsignedInteger('duration')->default(1)->nullable();

            $table->json('highlights')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('terms_and_conditions')->nullable();

            $table->date('booking_deadline')->nullable();
            $table->text('notes')->nullable()
                ->comment('For Internal Use Only - Not visible to customers');

            $table->softDeletes();
            $table->timestamps();

            $table->index(['state', 'visibility']);
            $table->index(['category', 'state']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
