<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nrp', 30)->unique();
            $table->string('name', 150);
            $table->string('photo')->nullable();
            $table->text('thesis_title');
            $table->decimal('gpa', 3, 2);
            $table->integer('study_duration')->comment('Total semesters');
            $table->enum('graduation_predicate', ['M', 'SM', 'C']);
            $table->string('semester', 10);

            $table->foreignId('period_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('faculty_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('department_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
