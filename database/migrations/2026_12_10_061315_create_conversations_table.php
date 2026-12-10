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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->unsignedSmallInteger('message_count')->default(0);
            $table->binary('history_blob');
            $table->timestamps();

            $table->unique(['user_id', 'vehicle_id'], 'uniq_user_vehicle');
            $table->index(['user_id', 'updated_at'], 'idx_user_updated');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE conversations ROW_FORMAT=DYNAMIC, MODIFY history_blob MEDIUMBLOB NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
