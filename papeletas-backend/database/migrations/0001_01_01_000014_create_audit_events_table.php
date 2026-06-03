<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_events', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');
            $table->string('event')->index();
            $table->jsonb('old_values')->nullable();
            $table->jsonb('new_values')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->dateTimeTz('created_at')->useCurrent();

            $table->index(['auditable_type', 'auditable_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE audit_events ADD COLUMN ip_address inet NULL');
            DB::statement('ALTER TABLE audit_events ADD COLUMN tags varchar[] NULL');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_events');
    }
};
