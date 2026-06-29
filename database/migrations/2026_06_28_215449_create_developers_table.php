<?php

declare(strict_types=1);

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
        Schema::create('developers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('github_id')->unique();
            $table->string('login')->unique();
            $table->string('name')->nullable();
            $table->string('avatar_url')->nullable();
            $table->string('html_url')->nullable();
            $table->text('bio')->nullable();
            $table->string('company')->nullable();
            $table->string('location')->nullable();
            $table->string('blog')->nullable();
            $table->string('email')->nullable();
            $table->integer('followers')->default(0);
            $table->integer('following')->default(0);
            $table->integer('public_repos')->default(0);
            $table->decimal('score', 8, 2)->nullable();
            $table->timestamp('github_created_at')->nullable();
            $table->timestamp('github_updated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('developers');
    }
};

