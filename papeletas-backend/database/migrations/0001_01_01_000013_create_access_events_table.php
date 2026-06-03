<?php

use App\Enums\AccessEventProcessingStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_events', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            $table->string('employee_dni')->index();
            $table->string('event_type')->index();
            $table->dateTimeTz('event_datetime')->index();
            $table->string('zkteco_event_id')->nullable()->index();
            $table->jsonb('raw_payload')->nullable();
            $table->string('processing_status')->default(AccessEventProcessingStatus::Pending->value)->index();
            $table->text('processing_message')->nullable();
            $table->foreignId('permission_tracking_id')->nullable()->constrained('permission_trackings')->nullOnDelete();
            $table->dateTimeTz('processed_at')->nullable();
            $table->dateTimeTz('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_events');
    }
};
