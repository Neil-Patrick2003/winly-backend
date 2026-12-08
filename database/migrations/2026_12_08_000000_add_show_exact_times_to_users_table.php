<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Whether the app shows the full date and time ("Dec 8, 2026, 6:32 AM")
     * instead of how long ago ("14m ago").
     *
     * A display preference, kept on the account rather than the device so it
     * follows the person to every phone and browser they sign in on.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('show_exact_times')->default(false)->after('is_private');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('show_exact_times');
        });
    }
};
