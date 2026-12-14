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
        Schema::create('tickets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 150);
            $table->text('description');
            $table->string('location', 100);
            $table->enum('category', ['GEDUNG', 'IT']);
            $table->enum('priority', ['LOW', 'MEDIUM', 'HIGH', 'URGENT']);
            $table->enum('status', ['OPEN', 'IN_PROGRESS', 'RESOLVED'])->default('OPEN');
            $table->string('attachment_path', 255)->nullable();
            $table->dateTime('sla_deadline');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();

            $table->index(['status', 'sla_deadline']);
            $table->index('priority');
            $table->index('category');
            $table->index('technician_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
