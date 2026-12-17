<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_job_id')->nullable()->constrained('career_jobs')->nullOnDelete();
            $table->string('job_title_applied');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('total_experience')->nullable();
            $table->string('current_company')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('resume_path');
            $table->text('cover_note')->nullable();
            $table->string('status')->default('Pending'); // Pending, Reviewing, Shortlisted, Rejected, Hired
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
