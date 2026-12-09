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
        // SQLite refuses to drop a column that still has an index on it.
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            Schema::table('products', function (Blueprint $table) {
                $table->dropUnique(['imei_serial']);
            });
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('imei_serial');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('imei_serial')->nullable();
        });
    }
};
