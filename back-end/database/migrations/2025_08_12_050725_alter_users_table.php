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
        if (!Schema::hasColumn('users', 'total_spent')) {
            Schema::table('users', function (Blueprint $table) {
                $table->decimal('total_spent', 15, 2)->default(0)->after('email');
            });
        }

        if (!Schema::hasColumn('users', 'current_badge_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->uuid('current_badge_id')->nullable()->after('total_spent');

                $table->foreign('current_badge_id')->references('id')->on('badges')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('users', 'beneficiary_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('beneficiary_code')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'current_badge_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['current_badge_id']);
                $table->dropColumn('current_badge_id');
            });
        }

        if (Schema::hasColumn('users', 'total_spent')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('total_spent');
            });
        }
        if (Schema::hasColumn('users', 'beneficiary_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('beneficiary_code');
            });
        }
    }
};
