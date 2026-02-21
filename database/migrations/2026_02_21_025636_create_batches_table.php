<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('item_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('lot_number');

            $table->decimal('received_qty', 12, 3);
            $table->decimal('remaining_qty', 12, 3);

            $table->date('expiry_date')->nullable();

            $table->foreignUuid('storage_id')
                ->constrained('storages')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};