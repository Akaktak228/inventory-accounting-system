<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_lines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_sheet_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('inventory_item_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('inventory_number_snapshot');
            $table->string('item_name_snapshot');
            $table->string('accounting_room_snapshot');

            $table->foreignId('actual_room_id')
                ->nullable()
                ->constrained('rooms')
                ->cascadeOnDelete();

            $table->string('presence_status')->nullable();
            $table->string('inspection_status')->default('pending');
            $table->string('condition')->nullable();

            $table->unsignedInteger('version')->default(1);
            $table->foreignId('inspected_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('inspected_at')->nullable();
            $table->timestamps();

            $table->unique([
                'inventory_sheet_id',
                'inventory_number_snapshot'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_lines');
    }
};
