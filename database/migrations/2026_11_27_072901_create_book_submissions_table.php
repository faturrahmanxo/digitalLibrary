<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30); // 'request' or 'self_written'
            $table->string('title');
            $table->string('author');
            $table->string('category')->nullable();
            $table->string('isbn', 50)->nullable();
            $table->text('notes')->nullable(); // Alasan usulan / sinopsis
            $table->string('file_path')->nullable(); // Naskah / Cover / Dokumen pendukung
            $table->string('file_name')->nullable();
            $table->string('status', 20)->default('pending'); // 'pending', 'approved', 'rejected'
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_submissions');
    }
};
