<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('student')->index();
            $t->string('phone', 30)->nullable();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });

        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('type', 10)->index();
            $t->string('title');
            $t->string('summary', 500);
            $t->longText('body')->nullable();
            $t->string('duration')->nullable();
            $t->string('schedule')->nullable();
            $t->string('mode')->nullable();
            $t->string('fee')->nullable();
            $t->json('features')->nullable();
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('destinations', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('summary', 500);
            $t->longText('overview')->nullable();
            $t->longText('requirements')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('summary', 500);
            $t->string('icon', 30)->default('compass');
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('detail')->nullable();
            $t->text('quote');
            $t->string('photo')->nullable();
            $t->boolean('has_consent')->default(false);
            $t->boolean('is_published')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('excerpt', 500);
            $t->longText('body');
            $t->string('image')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('question');
            $t->text('answer');
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('team_members', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('position');
            $t->text('bio')->nullable();
            $t->string('photo')->nullable();
            $t->boolean('is_published')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $t) {
            $t->id();
            $t->string('type', 20)->default('general')->index();
            $t->string('name');
            $t->string('phone', 30);
            $t->string('email')->nullable();
            $t->string('interest')->nullable();
            $t->text('message')->nullable();
            $t->date('preferred_date')->nullable();
            $t->string('preferred_time', 40)->nullable();
            $t->timestamp('consented_at');
            $t->string('source')->nullable();
            $t->string('status', 20)->default('new')->index();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('follow_ups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('inquiry_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('note');
            $t->string('next_action')->nullable();
            $t->dateTime('next_action_at')->nullable();
            $t->timestamps();
        });

        Schema::create('appointments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('inquiry_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('phone', 30);
            $t->dateTime('scheduled_at')->index();
            $t->foreignId('counselor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('status', 20)->default('scheduled');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('batches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $t->date('starts_on')->nullable();
            $t->string('schedule')->nullable();
            $t->unsignedInteger('capacity')->nullable();
            $t->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('batch_id')->constrained()->cascadeOnDelete();
            $t->string('status', 20)->default('active');
            $t->timestamps();
            $t->unique(['user_id', 'batch_id']);
        });

        Schema::create('resources', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('path');
            $t->timestamps();
        });

        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $t->string('institution')->nullable();
            $t->string('program')->nullable();
            $t->text('academic_details')->nullable();
            $t->string('stage', 30)->default('inquiry')->index();
            $t->foreignId('counselor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('student_note')->nullable();
            $t->text('internal_notes')->nullable();
            $t->timestamps();
        });

        Schema::create('documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('path');
            $t->string('status', 20)->default('received');
            $t->boolean('visible_to_student')->default(false);
            $t->timestamps();
        });

        Schema::create('practice_tests', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('type', 10);
            $t->string('section', 20)->default('reading');
            $t->text('instructions')->nullable();
            $t->longText('passage')->nullable();
            $t->unsignedInteger('duration_minutes')->default(20);
            $t->boolean('is_published')->default(false);
            $t->timestamps();
        });

        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('practice_test_id')->constrained()->cascadeOnDelete();
            $t->text('prompt');
            $t->string('kind', 10)->default('choice');
            $t->json('options')->nullable();
            $t->string('answer');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('practice_test_id')->constrained()->cascadeOnDelete();
            $t->timestamp('started_at');
            $t->dateTime('expires_at');
            $t->dateTime('submitted_at')->nullable();
            $t->json('answers')->nullable();
            $t->json('results')->nullable();
            $t->unsignedInteger('score')->nullable();
            $t->unsignedInteger('total')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['attempts', 'questions', 'practice_tests', 'documents', 'applications', 'resources', 'enrollments', 'batches', 'appointments', 'follow_ups', 'inquiries', 'team_members', 'faqs', 'posts', 'testimonials', 'services', 'destinations', 'courses', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('users', function (Blueprint $t) {
            $t->dropIndex(['role']);
            $t->dropColumn(['role', 'phone', 'is_active']);
        });
    }
};
