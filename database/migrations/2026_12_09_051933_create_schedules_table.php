<?php

declare(strict_types=1);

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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->foreignId('schedule_group_id')->nullable()->constrained('schedule_group')->nullOnDelete();
            $table->decimal('price', 10, 2);
            $table->date('departure_date');
            $table->date('return_date');
            $table->enum('status', ['available', 'few_slots', 'fully_booked'])->default('available');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['tour_id', 'departure_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
