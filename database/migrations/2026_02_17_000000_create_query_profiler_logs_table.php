<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('query_profiler_logs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('entry_id')->unique();
            $table->string('request_path')->nullable()->index();
            $table->string('request_method', 10)->nullable();
            $table->unsignedInteger('query_count')->default(0);
            $table->decimal('duration_ms', 10, 2)->default(0);
            $table->unsignedInteger('n_plus_one_score')->default(0);
            $table->longText('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('query_profiler_logs');
    }
};
