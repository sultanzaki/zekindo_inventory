<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name');

            $table->enum('category', [
                'chemical',
                'consumable',
                'glassware'
            ]);

            $table->string('unit'); // g, ml, pcs
            $table->decimal('minimum_stock', 12, 3)->nullable();

            $table->foreignUuid('default_storage_id')
                ->nullable()
                ->constrained('storages')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};