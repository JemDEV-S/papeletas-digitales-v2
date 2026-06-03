<?php

use App\Enums\ApprovalFlow;
use App\Enums\DocumentPolicy;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permission_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('with_pay')->default(true);
            $table->string('document_policy')->default(DocumentPolicy::None->value)->index();
            $table->string('approval_flow')->default(ApprovalFlow::DepartmentThenHr->value)->index();
            $table->jsonb('rules')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_types');
    }
};
