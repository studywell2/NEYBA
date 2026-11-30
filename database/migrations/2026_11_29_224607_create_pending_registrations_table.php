<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pending_registrations', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();

            // Securely hashed verification token
            $table->string('verification_token_hash');

            // Verification link expiration
            $table->timestamp('verification_expires_at');

            // Password setup link expiration
            $table->string('password_setup_token_hash')->nullable();
            $table->timestamp('password_setup_expires_at')->nullable();

            // Track successful email verification
            $table->timestamp('email_verified_at')->nullable();

            $table->timestamps();

            $table->index('verification_expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_registrations');
    }
};
