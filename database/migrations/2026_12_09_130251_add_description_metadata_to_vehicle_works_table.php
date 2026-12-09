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
        Schema::table('vehicle_works', function (Blueprint $table) {
            $table->string('description_status', 32)->default('pending')->after('description');
            $table->string('description_skip_reason')->nullable()->after('description_status');
            $table->timestamp('description_generated_at')->nullable()->after('description_skip_reason');
            $table->timestamp('description_last_attempt_at')->nullable()->after('description_generated_at');
            $table->unsignedInteger('description_version')->nullable()->after('description_last_attempt_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_works', function (Blueprint $table) {
            $table->dropColumn([
                'description_status',
                'description_skip_reason',
                'description_generated_at',
                'description_last_attempt_at',
                'description_version',
            ]);
        });
    }
};
