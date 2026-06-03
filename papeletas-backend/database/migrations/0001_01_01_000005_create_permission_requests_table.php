<?php

use App\Enums\PermissionRequestStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permission_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('request_number')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignId('permission_type_id')->constrained('permission_types')->restrictOnDelete();
            $table->date('permission_date')->index();
            $table->text('reason')->nullable();
            $table->string('status')->default(PermissionRequestStatus::Draft->value)->index();
            $table->string('first_instance_strategy')->nullable()->index();
            $table->smallInteger('current_approval_step')->nullable();
            $table->dateTimeTz('submitted_at')->nullable();
            $table->dateTimeTz('approved_at')->nullable();
            $table->dateTimeTz('rejected_at')->nullable();
            $table->dateTimeTz('cancelled_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('approved_directly_by_hr')->default(false)->index();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'permission_date']);
            $table->index(['department_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_requests');
    }
};
