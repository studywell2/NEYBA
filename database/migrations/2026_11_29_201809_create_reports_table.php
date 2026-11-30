<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('report_category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('neighbourhood_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('status')->default('pending');
            // pending, verified, disputed, rejected, expired

            $table->string('condition')->nullable();
            // available, unavailable, disrupted, restored, busy, etc.

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->unsignedInteger('confirmation_count')->default(0);
            $table->unsignedInteger('dispute_count')->default(0);

            $table->timestamp('reported_at');
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            $table->index(['neighbourhood_id', 'status']);
            $table->index(['report_category_id', 'status']);
            $table->index('reported_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
