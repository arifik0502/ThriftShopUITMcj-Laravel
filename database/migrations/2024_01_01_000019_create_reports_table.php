<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();

            // BUG FIX: the original enum was ('product','user','order','other')
            // but report-issue.php actually inserts 'scam' and 'fraud' and
            // 'bug' too, and the admin report.php dashboard filters/
            // aggregates on those same values. Widened to match what the
            // application actually uses end-to-end.
            $table->enum('report_type', ['scam', 'fraud', 'bug', 'product', 'user', 'order', 'other']);

            $table->unsignedBigInteger('reported_item_id')->nullable();
            $table->string('reason');
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'investigating', 'resolved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status', 'idx_status');
            $table->index('report_type', 'idx_type');
            $table->index('reporter_id', 'idx_reporter');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
