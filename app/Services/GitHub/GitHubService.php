<?php

declare(strict_types=1);

namespace App\Services\GitHub;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class GitHubService
{
    public function searchDevelopers(
        string $search,
        string $username,
        string $language,
        string $country,
        ?int $minimumRepos,
        ?int $minimumFollowers,
        int $perPage = 10,
        int $page = 1,
    ): array {
        $developers = $this->searchByQuery(
            query: $this->buildQuery($search, $username, $language, $country, $minimumRepos, $minimumFollowers),
            perPage: $perPage,
            page: $page,
        );

        if ($developers === [] && trim($username) !== '') {
            return $this->searchByQuery(
                query: 'user:'.trim($username),
                perPage: $perPage,
                page: $page,
            );
        }

        return $developers;
    }

    public function buildQuery(
        string $search,
        string $username,
        string $language,
        string $country,
        ?int $minimumRepos,
        ?int $minimumFollowers,
    ): string {
        $username = trim($username);
        $country = trim($country);
        $language = trim($language);

        return collect([
            trim($search),
            $username !== '' ? 'user:'.$username : '',
            $language !== '' ? 'language:'.$language : '',
            $country !== '' ? 'location:'.$country : '',
            $minimumRepos !== null ? 'repos:>'.$minimumRepos : '',
            $minimumFollowers !== null ? 'followers:>'.$minimumFollowers : '',
        ])
            ->filter(fn (string $value): bool => $value !== '')
            ->implode(' ');
    }

    protected function searchByQuery(string $query, int $perPage, int $page): array
    {
        $response = $this->request()
            ->get('https://api.github.com/search/users', [
                'q' => $query,
                'per_page' => $perPage,
                'page' => $page,
            ])
            ->throw();

        $developers = collect($response->json('items', []))
            ->map(fn (array $developer): array => [
                'github_id' => $developer['id'],
                'login' => $developer['login'],
                'avatar_url' => $developer['avatar_url'],
                'html_url' => $developer['html_url'],
                'score' => $developer['score'] ?? null,
            ])
            ->values();

        if ($developers->isEmpty()) {
            return [];
        }

        $details = $this->fetchDeveloperDetails($developers->pluck('login')->all());

        return $developers
            ->map(fn (array $developer): array => $this->decorateDeveloper(array_merge($developer, $details[$developer['login']] ?? [])))
            ->all();
    }

    protected function fetchDeveloperDetails(array $logins): array
    {
        return collect($logins)
            ->mapWithKeys(function (string $login): array {
                $response = $this->request()->get("https://api.github.com/users/{$login}");

                if (! $response->successful()) {
                    return [$login => []];
                }

                $profile = $response->json();

                return [
                    $login => [
                        'name' => $profile['name'] ?? null,
                        'bio' => $profile['bio'] ?? null,
                        'company' => $profile['company'] ?? null,
                        'location' => $profile['location'] ?? null,
                        'blog' => $profile['blog'] ?? null,
                        'email' => $profile['email'] ?? null,
                        'followers' => $profile['followers'] ?? null,
                        'following' => $profile['following'] ?? null,
                        'public_repos' => $profile['public_repos'] ?? null,
                    ],
                ];
            })
            ->all();
    }

    protected function decorateDeveloper(array $developer): array
    {
        $communityScore = min(30, (int) round(log10(((int) ($developer['followers'] ?? 0)) + 1) * 10));
        $repositoryScore = min(30, (int) round((min((int) ($developer['public_repos'] ?? 0), 60) / 60) * 30));
        $completenessSignals = collect(['name', 'bio', 'company', 'location', 'blog'])
            ->filter(fn (string $field): bool => filled($developer[$field] ?? null))
            ->count();
        $completenessScore = $completenessSignals * 4;
        $contactSignals = collect(['company', 'blog', 'email'])
            ->filter(fn (string $field): bool => filled($developer[$field] ?? null))
            ->count();
        $contactScore = $contactSignals * 5;
        $trustScore = filled($developer['html_url'] ?? null) ? 5 : 0;
        $evaluationScore = min(100, $communityScore + $repositoryScore + $completenessScore + $contactScore + $trustScore);

        return array_merge($developer, [
            'community_score' => $communityScore,
            'repository_score' => $repositoryScore,
            'completeness_score' => $completenessScore,
            'contact_score' => $contactScore,
            'evaluation_score' => $evaluationScore,
            'evaluation_label' => $this->evaluationLabel($evaluationScore),
            'profile_completeness' => $completenessSignals * 20,
        ]);
    }

    protected function evaluationLabel(int $evaluationScore): string
    {
        return match (true) {
            $evaluationScore >= 85 => 'Elite',
            $evaluationScore >= 70 => 'Forte',
            $evaluationScore >= 55 => 'Promissor',
            default => 'Em observacao',
        };
    }

    protected function request(): PendingRequest
    {
        $request = Http::acceptJson()
            ->withHeaders([
                'X-GitHub-Api-Version' => '2022-11-28',
            ])
            ->connectTimeout(5)
            ->timeout(10)
            ->retry(2, 200);

        $token = (string) config('services.github.token');

        if ($token !== '') {
            $request = $request->withToken($token);
        }

        return $request;
    }
}
