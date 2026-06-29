<?php

declare(strict_types=1);

use App\Enums\DeveloperReviewStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('developer_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('github_id')->index();
            $table->string('developer_login');
            $table->string('developer_name')->nullable();
            $table->string('html_url')->nullable();
            $table->unsignedSmallInteger('evaluation_score')->nullable();
            $table->unsignedTinyInteger('overall_rating');
            $table->string('status')->default(DeveloperReviewStatus::Watchlist->value);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'github_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('developer_reviews');
    }
};
