<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Developer
 *
 * Represents an open-source developer profile fetched from GitHub.
 *
 * @property int $id
 * @property int $github_id
 * @property string $login
 * @property string|null $name
 * @property string|null $avatar_url
 * @property string|null $html_url
 * @property string|null $bio
 * @property string|null $company
 * @property string|null $location
 * @property string|null $blog
 * @property string|null $email
 * @property int $followers
 * @property int $following
 * @property int $public_repos
 * @property float|null $score
 * @property \Illuminate\Support\Carbon|null $github_created_at
 * @property \Illuminate\Support\Carbon|null $github_updated_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Developer extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'github_id',
        'login',
        'name',
        'avatar_url',
        'html_url',
        'bio',
        'company',
        'location',
        'blog',
        'email',
        'followers',
        'following',
        'public_repos',
        'score',
        'github_created_at',
        'github_updated_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'github_id' => 'integer',
            'followers' => 'integer',
            'following' => 'integer',
            'public_repos' => 'integer',
            'score' => 'float',
            'github_created_at' => 'datetime',
            'github_updated_at' => 'datetime',
        ];
    }
}

