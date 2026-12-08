<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (! Schema::hasColumn('borrowings', 'borrow_category')) {
                $table->string('borrow_category', 20)->default('standard')->after('loan_type');
            }
            if (! Schema::hasColumn('borrowings', 'requested_duration_days')) {
                $table->unsignedSmallInteger('requested_duration_days')->default(7)->after('borrow_category');
            }
            if (! Schema::hasColumn('borrowings', 'special_reason')) {
                $table->text('special_reason')->nullable()->after('requested_duration_days');
            }
            if (! Schema::hasColumn('borrowings', 'extension_status')) {
                $table->string('extension_status', 20)->nullable()->after('rejection_reason');
            }
            if (! Schema::hasColumn('borrowings', 'extension_days')) {
                $table->unsignedSmallInteger('extension_days')->nullable()->after('extension_status');
            }
            if (! Schema::hasColumn('borrowings', 'extension_reason')) {
                $table->text('extension_reason')->nullable()->after('extension_days');
            }
            if (! Schema::hasColumn('borrowings', 'extension_requested_at')) {
                $table->timestamp('extension_requested_at')->nullable()->after('extension_reason');
            }
            if (! Schema::hasColumn('borrowings', 'extension_approved_by')) {
                $table->foreignId('extension_approved_by')->nullable()->after('extension_requested_at')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('borrowings', 'extension_approved_at')) {
                $table->timestamp('extension_approved_at')->nullable()->after('extension_approved_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (Schema::hasColumn('borrowings', 'extension_approved_by')) {
                $table->dropConstrainedForeignId('extension_approved_by');
            }
            $columns = [
                'borrow_category',
                'requested_duration_days',
                'special_reason',
                'extension_status',
                'extension_days',
                'extension_reason',
                'extension_requested_at',
                'extension_approved_at',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('borrowings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
