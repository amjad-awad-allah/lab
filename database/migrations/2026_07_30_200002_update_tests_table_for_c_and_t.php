<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->renameColumn('measurement', 'measurement_c');
        });

        Schema::table('tests', function (Blueprint $table) {
            $table->decimal('measurement_t', 10, 4)->nullable()->after('measurement_c');
        });
    }

    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->dropColumn('measurement_t');
            $table->renameColumn('measurement_c', 'measurement');
        });
    }
};
