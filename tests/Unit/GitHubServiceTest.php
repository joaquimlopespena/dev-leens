<?php

declare(strict_types=1);

use App\Services\GitHub\GitHubService;

/**
 * Helper class to expose protected methods of GitHubService for unit testing.
 */
class TestingGitHubService extends GitHubService
{
    /**
     * Expose the protected decorateDeveloper method for testing.
     *
     * @param array $developer
     * @return array
     */
    public function exposeDecorateDeveloper(array $developer): array
    {
        return $this->decorateDeveloper($developer);
    }
}

test('community score is calculated using logarithmic scale and capped at 30', function () {
    $service = new TestingGitHubService();

    // 0 followers -> log10(0 + 1) * 10 = 0
    $result = $service->exposeDecorateDeveloper(['followers' => 0]);
    expect($result['community_score'])->toBe(0);

    // 9 followers -> log10(10) * 10 = 10
    $result = $service->exposeDecorateDeveloper(['followers' => 9]);
    expect($result['community_score'])->toBe(10);

    // 99 followers -> log10(100) * 10 = 20
    $result = $service->exposeDecorateDeveloper(['followers' => 99]);
    expect($result['community_score'])->toBe(20);

    // 999 followers -> log10(1000) * 10 = 30
    $result = $service->exposeDecorateDeveloper(['followers' => 999]);
    expect($result['community_score'])->toBe(30);

    // 5000 followers -> capped at 30
    $result = $service->exposeDecorateDeveloper(['followers' => 5000]);
    expect($result['community_score'])->toBe(30);
});

test('repository score is calculated linearly and capped at 30', function () {
    $service = new TestingGitHubService();

    // 0 repos -> 0
    $result = $service->exposeDecorateDeveloper(['public_repos' => 0]);
    expect($result['repository_score'])->toBe(0);

    // 10 repos -> (10/60) * 30 = 5
    $result = $service->exposeDecorateDeveloper(['public_repos' => 10]);
    expect($result['repository_score'])->toBe(5);

    // 30 repos -> (30/60) * 30 = 15
    $result = $service->exposeDecorateDeveloper(['public_repos' => 30]);
    expect($result['repository_score'])->toBe(15);

    // 60 repos -> (60/60) * 30 = 30
    $result = $service->exposeDecorateDeveloper(['public_repos' => 60]);
    expect($result['repository_score'])->toBe(30);

    // 120 repos -> capped at 30
    $result = $service->exposeDecorateDeveloper(['public_repos' => 120]);
    expect($result['repository_score'])->toBe(30);
});

test('profile completeness score counts existing profile fields', function () {
    $service = new TestingGitHubService();

    // 0 fields filled
    $result = $service->exposeDecorateDeveloper([]);
    expect($result['completeness_score'])->toBe(0);
    expect($result['profile_completeness'])->toBe(0);

    // 3 fields filled -> 3 * 4 = 12, completeness percent = 3 * 20 = 60%
    $result = $service->exposeDecorateDeveloper([
        'name' => 'John Doe',
        'bio' => 'Developer',
        'location' => 'Brazil',
    ]);
    expect($result['completeness_score'])->toBe(12);
    expect($result['profile_completeness'])->toBe(60);

    // All 5 fields filled -> 5 * 4 = 20, completeness percent = 100%
    $result = $service->exposeDecorateDeveloper([
        'name' => 'John Doe',
        'bio' => 'Developer',
        'company' => 'Acme Inc',
        'location' => 'Brazil',
        'blog' => 'https://johndoe.com',
    ]);
    expect($result['completeness_score'])->toBe(20);
    expect($result['profile_completeness'])->toBe(100);
});

test('contact score counts contact signals and trust score checks html_url', function () {
    $service = new TestingGitHubService();

    // 0 contact signals, no html_url
    $result = $service->exposeDecorateDeveloper([]);
    expect($result['contact_score'])->toBe(0);
    expect($result['evaluation_score'])->toBe(0); // 0 community + 0 repo + 0 completeness + 0 contact + 0 trust

    // 2 contact signals filled -> 2 * 5 = 10, with html_url (+5 trust)
    $result = $service->exposeDecorateDeveloper([
        'company' => 'Acme Inc',
        'email' => 'john@acme.com',
        'html_url' => 'https://github.com/johndoe',
    ]);
    expect($result['contact_score'])->toBe(10);
    expect($result['evaluation_score'])->toBe(19); // 0 community + 0 repo + 4 completeness (company) + 10 contact + 5 trust
});

test('overall evaluation score combines all metrics and determines the label', function () {
    $service = new TestingGitHubService();

    // Elite score (>= 85)
    $result = $service->exposeDecorateDeveloper([
        'followers' => 999, // 30
        'public_repos' => 60, // 30
        'name' => 'John Doe',
        'bio' => 'Developer',
        'company' => 'Acme Inc',
        'location' => 'Brazil',
        'blog' => 'https://johndoe.com', // 20 completeness, 10 contact (company, blog)
        'email' => 'john@acme.com', // +5 contact (email) = 15 contact
        'html_url' => 'https://github.com/johndoe', // +5 trust
    ]);
    expect($result['evaluation_score'])->toBe(100);
    expect($result['evaluation_label'])->toBe('Elite');

    // Forte score (70-84)
    $result = $service->exposeDecorateDeveloper([
        'followers' => 99, // 20
        'public_repos' => 30, // 15
        'name' => 'John Doe',
        'bio' => 'Developer',
        'company' => 'Acme Inc',
        'location' => 'Brazil',
        'blog' => 'https://johndoe.com', // 20 completeness, 10 contact
        'html_url' => 'https://github.com/johndoe', // +5 trust
    ]);
    expect($result['evaluation_score'])->toBe(70);
    expect($result['evaluation_label'])->toBe('Forte');

    // Promissor score (55-69)
    $result = $service->exposeDecorateDeveloper([
        'followers' => 9, // 10
        'public_repos' => 30, // 15
        'name' => 'John Doe',
        'bio' => 'Developer',
        'location' => 'Brazil', // 12 completeness, 0 contact
        'html_url' => 'https://github.com/johndoe', // +5 trust
    ]);
    expect($result['evaluation_score'])->toBe(42); // 10 + 15 + 12 + 0 + 5 = 42 (match default)
    expect($result['evaluation_label'])->toBe('Em observacao');

    $result = $service->exposeDecorateDeveloper([
        'followers' => 99, // 20
        'public_repos' => 30, // 15
        'name' => 'John Doe',
        'bio' => 'Developer',
        'location' => 'Brazil', // 12 completeness
        'html_url' => 'https://github.com/johndoe', // +5 trust
        'company' => 'Acme Inc', // +4 completeness (not possible, already counted), but +5 contact
    ]);
    expect($result['evaluation_score'])->toBe(61); // 20 + 15 + 16 (name, bio, location, company) + 5 (company) + 5 (trust) = 61
    expect($result['evaluation_label'])->toBe('Promissor');
});
