<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('serial_number')->unique();
            $table->string('model')->nullable();
            $table->string('location')->nullable();
            $table->string('agent_type')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->dateTimeTz('last_heartbeat_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE agents ADD COLUMN ip_address inet NULL');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
