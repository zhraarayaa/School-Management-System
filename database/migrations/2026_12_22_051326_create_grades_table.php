<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('tbl_students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('tbl_subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('tbl_teachers')->nullOnDelete();
            $table->decimal('assignment_score', 5, 2)->default(0); // Tugas
            $table->decimal('midterm_score', 5, 2)->default(0);    // UTS
            $table->decimal('final_score', 5, 2)->default(0);      // UAS
            $table->decimal('average_score', 5, 2)->default(0);    // Rata-rata
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['academic_year_id', 'student_id', 'subject_id'], 'grades_period_student_subject_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
