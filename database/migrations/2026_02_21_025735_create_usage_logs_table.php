<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('usage_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('item_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignUuid('batch_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->decimal('qty', 12, 3);

            $table->text('purpose')->nullable();

            $table->foreignUuid('storage_id')
                ->nullable()
                ->constrained('storages')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usage_logs');
    }
};