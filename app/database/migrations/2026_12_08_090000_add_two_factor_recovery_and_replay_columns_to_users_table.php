<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hashed, single-use fallback codes. Stored as JSON; the plaintext
            // is shown exactly once, at generation time.
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_confirmed_at');

            // The last accepted TOTP time step. Without it, a code stays valid
            // for its whole 30s window (and the ±1 drift window), so anyone who
            // observes a code — shoulder surfing, a proxy log, a screenshot —
            // can replay it.
            $table->unsignedBigInteger('two_factor_last_used_step')->nullable()->after('two_factor_recovery_codes');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_recovery_codes', 'two_factor_last_used_step']);
        });
    }
};
