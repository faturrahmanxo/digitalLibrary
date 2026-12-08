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
        Schema::table('books', function (Blueprint $table) {
            if (! Schema::hasColumn('books', 'ddc_number')) {
                $table->string('ddc_number', 100)->nullable()->after('isbn');
            }
            if (! Schema::hasColumn('books', 'physical_description')) {
                $table->string('physical_description', 255)->nullable()->after('edition');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'ddc_number')) {
                $table->dropColumn('ddc_number');
            }
            if (Schema::hasColumn('books', 'physical_description')) {
                $table->dropColumn('physical_description');
            }
        });
    }
};
