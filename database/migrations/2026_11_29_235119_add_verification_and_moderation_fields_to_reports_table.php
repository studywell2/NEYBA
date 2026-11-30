<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {

            $table->string('verification_status')
                ->default('unverified')
                ->after('status');

            $table->string('visibility')
                ->default('public')
                ->after('verification_status');

            $table->timestamp('last_confirmed_at')
                ->nullable()
                ->after('dispute_count');

            $table->foreignId('reviewed_by')
                ->nullable()
                ->after('last_confirmed_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')
                ->nullable()
                ->after('reviewed_by');

            $table->index(
                ['visibility', 'verification_status', 'reported_at'],
                'reports_public_verification_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {

            $table->dropIndex('reports_public_verification_index');

            $table->dropConstrainedForeignId('reviewed_by');

            $table->dropColumn([
                'verification_status',
                'visibility',
                'last_confirmed_at',
                'reviewed_at',
            ]);
        });
    }
};
