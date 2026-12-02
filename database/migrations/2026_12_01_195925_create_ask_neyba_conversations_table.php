<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ask_neyba_conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('neighbourhood_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('title', 180)->default('New Conversation');

            $table->timestamp('last_message_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'updated_at']);
            $table->index(['user_id', 'last_message_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ask_neyba_conversations');
    }
};
