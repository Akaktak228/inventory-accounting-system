
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventory_sheets', function (Blueprint $table) {
            $table->renameColumn('created_id', 'created_by');
        });
    }

    public function down(): void
    {
        Schema::table('inventory_sheets', function (Blueprint $table) {
            $table->renameColumn('created_by', 'created_id');
        });
    }
};
