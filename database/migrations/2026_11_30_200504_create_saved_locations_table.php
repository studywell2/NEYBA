<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saved_locations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('neighbourhood_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->boolean('is_default')->default(false);

            $table->timestamps();

            // Prevent users from saving the same neighbourhood twice.
            $table->unique(
                ['user_id', 'neighbourhood_id'],
                'saved_locations_user_neighbourhood_unique'
            );

            $table->index(['user_id', 'is_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_locations');
    }
};
