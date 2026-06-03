<?php

use App\Enums\PermissionTrackingStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permission_trackings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('permission_request_id')->unique()->constrained('permission_requests')->cascadeOnDelete();
            $table->string('employee_dni')->index();
            $table->date('permission_date')->index();
            $table->string('status')->default(PermissionTrackingStatus::PendingDeparture->value)->index();
            $table->dateTimeTz('departure_datetime')->nullable();
            $table->dateTimeTz('return_datetime')->nullable();
            $table->integer('actual_minutes_used')->nullable();
            $table->string('departure_source')->nullable();
            $table->string('return_source')->nullable();
            $table->foreignId('registered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('departure_agent_id')->nullable()->constrained('agents')->nullOnDelete();
            $table->foreignId('return_agent_id')->nullable()->constrained('agents')->nullOnDelete();
            $table->dateTimeTz('auto_closed_at')->nullable();
            $table->string('auto_close_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestampsTz();

            $table->index(['employee_dni', 'permission_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_trackings');
    }
};
