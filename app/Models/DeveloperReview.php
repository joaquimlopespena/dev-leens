<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DeveloperReviewStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'github_id',
    'developer_login',
    'developer_name',
    'html_url',
    'evaluation_score',
    'overall_rating',
    'status',
    'notes',
])]
class DeveloperReview extends Model
{
    protected function casts(): array
    {
        return [
            'evaluation_score' => 'integer',
            'overall_rating' => 'integer',
            'status' => DeveloperReviewStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
