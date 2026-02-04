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
        if (! Schema::hasColumn('users', 'stripe_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('stripe_id')->nullable()->index();
            });
        }

        if (! Schema::hasColumn('users', 'pm_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('pm_type')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'pm_last_four')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('pm_last_four', 4)->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'trial_ends_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('trial_ends_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = array_values(array_filter([
            Schema::hasColumn('users', 'stripe_id') ? 'stripe_id' : null,
            Schema::hasColumn('users', 'pm_type') ? 'pm_type' : null,
            Schema::hasColumn('users', 'pm_last_four') ? 'pm_last_four' : null,
            Schema::hasColumn('users', 'trial_ends_at') ? 'trial_ends_at' : null,
        ]));

        if ($columns !== []) {
            Schema::table('users', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
