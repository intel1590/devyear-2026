<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('repositories', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('github_id')->unique(); $table->string('name'); $table->string('full_name')->index();
            $table->text('description')->nullable(); $table->text('html_url'); $table->string('language')->nullable()->index();
            $table->unsignedInteger('stars')->default(0); $table->unsignedInteger('forks')->default(0);
            $table->boolean('is_fork')->default(false); $table->boolean('is_private')->default(false);
            $table->timestamp('created_at_github')->nullable(); $table->timestamp('pushed_at_github')->nullable(); $table->timestamps();
        });
        Schema::create('commits', function (Blueprint $table) {
            $table->id(); $table->foreignId('repository_id')->constrained()->cascadeOnDelete(); $table->string('sha', 40)->unique();
            $table->text('message')->nullable(); $table->string('author_login')->nullable()->index(); $table->string('author_name')->nullable();
            $table->timestamp('committed_at')->index(); $table->text('html_url')->nullable(); $table->timestamps();
        });
        Schema::create('milestones', function (Blueprint $table) {
            $table->id(); $table->string('title'); $table->text('description')->nullable(); $table->string('category')->default('achievement');
            $table->date('occurred_on')->index(); $table->text('url')->nullable(); $table->timestamps();
        });
        Schema::create('learning_records', function (Blueprint $table) {
            $table->id(); $table->string('title'); $table->text('description')->nullable(); $table->string('technology')->nullable();
            $table->date('learned_on')->index(); $table->text('resource_url')->nullable(); $table->timestamps();
        });
        Schema::create('ai_reports', function (Blueprint $table) {
            $table->id(); $table->unsignedSmallInteger('year')->index(); $table->json('content'); $table->string('model')->nullable(); $table->timestamps();
            $table->unique('year');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('ai_reports'); Schema::dropIfExists('learning_records'); Schema::dropIfExists('milestones'); Schema::dropIfExists('commits'); Schema::dropIfExists('repositories');
    }
};
