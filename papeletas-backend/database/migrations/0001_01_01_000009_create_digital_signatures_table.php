<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_signatures', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('permission_request_id')->constrained('permission_requests')->cascadeOnDelete();
            $table->foreignId('approval_id')->unique()->constrained('approvals')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('provider')->index();
            $table->string('signature_stage')->index();
            $table->string('certificate_serial')->nullable();
            $table->string('signature_hash')->nullable();
            $table->string('document_hash')->nullable();
            $table->string('document_path')->nullable();
            $table->dateTimeTz('signed_at')->nullable();
            $table->boolean('is_valid')->default(false)->index();
            $table->string('validation_status')->nullable()->index();
            $table->jsonb('certificate_data')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_signatures');
    }
};
