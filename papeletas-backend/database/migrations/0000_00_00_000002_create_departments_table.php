<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->smallInteger('level')->default(0)->index();
            $table->string('path')->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE departments ADD COLUMN path_ltree ltree NULL');
            DB::statement('CREATE INDEX departments_path_ltree_gist ON departments USING GIST (path_ltree)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
