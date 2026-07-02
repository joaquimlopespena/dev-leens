<?php

declare(strict_types=1);

use App\Enums\DeveloperReviewStatus;
use App\Enums\UserRole;
use App\Livewire\DeveloperSearch;
use App\Models\DeveloperReview;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

test('guests are redirected to login when accessing the cto panel', function () {
    $this->get(route('developers.index'))
        ->assertRedirect(route('login'));
});

test('authorized recruiters can access the cto panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('developers.index'))
        ->assertSuccessful()
        ->assertSeeLivewire(DeveloperSearch::class)
        ->assertSee('Workspace do CTO');
});

test('cto can create an authorized recruiter from the panel', function () {
    $cto = User::factory()->cto()->create();

    Livewire::actingAs($cto)
        ->test(DeveloperSearch::class)
        ->set('activeTab', 'users')
        ->set('newUserName', 'Ana Recrutadora')
        ->set('newUserEmail', 'ana@devleens.com')
        ->set('newUserPassword', 'password123')
        ->set('newUserRole', UserRole::Recruiter->value)
        ->call('createAuthorizedUser');

    $createdUser = User::where('email', 'ana@devleens.com')->first();

    expect($createdUser)->not->toBeNull();
    expect($createdUser->role)->toBe(UserRole::Recruiter);
    expect($createdUser->is_authorized)->toBeTrue();
});

test('search results show detailed profile data and internal evaluation metrics', function () {
    $user = User::factory()->create();

    Http::fake([
        'https://api.github.com/search/users*' => Http::response([
            'items' => [[
                'id' => 1,
                'login' => 'octocat',
                'avatar_url' => 'https://avatars.githubusercontent.com/u/1?v=4',
                'html_url' => 'https://github.com/octocat',
                'score' => 1.0,
            ]],
        ]),
        'https://api.github.com/users/octocat' => Http::response([
            'name' => 'The Octocat',
            'bio' => 'Mascot and mona lisa of GitHub.',
            'company' => '@github',
            'location' => 'San Francisco',
            'blog' => 'https://github.blog',
            'email' => 'octocat@github.com',
            'followers' => 20,
            'following' => 0,
            'public_repos' => 8,
        ]),
    ]);

    Livewire::actingAs($user)
        ->test(DeveloperSearch::class)
        ->call('searchDevelopers')
        ->assertSee('The Octocat')
        ->assertSee('Mascot and mona lisa of GitHub.')
        ->assertSee('Company: @github')
        ->assertSee('Location: San Francisco')
        ->assertSee('Followers')
        ->assertSee('20')
        ->assertSee('Repos')
        ->assertSee('8')
        ->assertSee('Score')
        ->assertSee('Salvar avaliacao');
});

test('authorized users can save developer reviews to the crm', function () {
    $user = User::factory()->create();

    Http::fake([
        'https://api.github.com/search/users*' => Http::response([
            'items' => [[
                'id' => 1,
                'login' => 'octocat',
                'avatar_url' => 'https://avatars.githubusercontent.com/u/1?v=4',
                'html_url' => 'https://github.com/octocat',
                'score' => 1.0,
            ]],
        ]),
        'https://api.github.com/users/octocat' => Http::response([
            'name' => 'The Octocat',
            'bio' => 'Mascot and mona lisa of GitHub.',
            'company' => '@github',
            'location' => 'San Francisco',
            'blog' => 'https://github.blog',
            'email' => 'octocat@github.com',
            'followers' => 20,
            'following' => 0,
            'public_repos' => 8,
        ]),
    ]);

    Livewire::actingAs($user)
        ->test(DeveloperSearch::class)
        ->call('searchDevelopers')
        ->set('reviewDrafts.1.overall_rating', 5)
        ->set('reviewDrafts.1.status', DeveloperReviewStatus::Shortlist->value)
        ->set('reviewDrafts.1.notes', 'Excelente fit para backend Laravel.')
        ->call('saveReview', 1);

    $review = DeveloperReview::query()->first();

    expect($review)->not->toBeNull();
    expect($review->developer_login)->toBe('octocat');
    expect($review->overall_rating)->toBe(5);
    expect($review->status)->toBe(DeveloperReviewStatus::Shortlist);
});

test('filtered username search falls back to exact login search when necessary', function () {
    $user = User::factory()->create();

    Http::fake([
        'https://api.github.com/search/users*' => Http::sequence()
            ->push(['items' => []])
            ->push(['items' => [[
                'id' => 2,
                'login' => 'JoaquimLP',
                'avatar_url' => 'https://avatars.githubusercontent.com/u/2?v=4',
                'html_url' => 'https://github.com/JoaquimLP',
                'score' => 1.0,
            ]]]),
        'https://api.github.com/users/JoaquimLP' => Http::response([
            'name' => 'Joaquim Lopes',
            'bio' => 'PHP developer',
            'company' => null,
            'location' => 'Brazil',
            'blog' => null,
            'email' => null,
            'followers' => 10,
            'following' => 5,
            'public_repos' => 15,
        ]),
    ]);

    Livewire::actingAs($user)
        ->test(DeveloperSearch::class)
        ->set('username', 'JoaquimLP')
        ->set('country', 'Brazil')
        ->call('searchDevelopers')
        ->assertSee('Joaquim Lopes');

    Http::assertSentCount(3);
});

test('unauthorized users are redirected to the waiting-authorization notice page when trying to access the panel', function () {
    /** @var \App\Models\User $user */
    $user = User::factory()->unauthorized()->create();

    $this->actingAs($user)
        ->get(route('developers.index'))
        ->assertRedirect(route('waiting-authorization'));
});

test('authorized users are redirected to the developer index if accessing the waiting-authorization page', function () {
    /** @var \App\Models\User $user */
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('waiting-authorization'))
        ->assertRedirect(route('developers.index'));
});

test('unauthorized users see the waiting-authorization notice page', function () {
    /** @var \App\Models\User $user */
    $user = User::factory()->unauthorized()->create();

    $this->actingAs($user)
        ->get(route('waiting-authorization'))
        ->assertOk()
        ->assertSeeVolt('pages.auth.waiting-authorization')
        ->assertSee('Acesso Pendente')
        ->assertSee('Aguardando Autorização');
});
