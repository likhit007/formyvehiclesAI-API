<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('vehicle_works')
            ->where('is_completed', true)
            ->orWhere('status', 'completed')
            ->update(['status' => '1']);

        DB::table('vehicle_works')
            ->where('status', '!=', '1')
            ->update(['status' => '0']);

        Schema::table('vehicle_works', function (Blueprint $table) {
            $table->unsignedTinyInteger('status')->default(0)->change();
            $table->dropColumn('is_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_works', function (Blueprint $table) {
            $table->boolean('is_completed')->default(false)->after('cycle');
            $table->string('status')->default('pending')->change();
        });
    }
};
