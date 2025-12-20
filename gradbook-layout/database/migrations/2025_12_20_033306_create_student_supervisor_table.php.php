<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_supervisor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('supervisor_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->integer('order_no')->default(1)
                  ->comment('Supervisor order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_supervisor');
    }
};
