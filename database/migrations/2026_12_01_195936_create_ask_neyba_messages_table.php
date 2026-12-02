<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ask_neyba_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('ask_neyba_conversations')
                ->cascadeOnDelete();

            // user or assistant
            $table->string('role', 20);

            $table->longText('content');

            // Additional information such as report references
            // and response metadata.
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ask_neyba_messages');
    }
};
