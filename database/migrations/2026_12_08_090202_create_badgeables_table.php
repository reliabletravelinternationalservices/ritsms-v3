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
        Schema::create('badgeables', function (Blueprint $table) {
            $table->foreignId('badge_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->morphs('badgeable');

            $table->timestamps();

            $table->unique([
                'badgeable_type',
                'badgeable_id',
                'badge_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badgeables');
    }
};
