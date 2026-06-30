<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\DeveloperReviewStatus;
use App\Enums\UserRole;
use App\Models\DeveloperReview;
use App\Models\User;
use App\Services\GitHub\GitHubService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Session;
use Livewire\Component;
use Throwable;

class DeveloperSearch extends Component
{
    #[Session]
    public string $activeTab = 'search';

    #[Session]
    public string $search = '';

    #[Session]
    public string $username = '';

    #[Session]
    public string $language = 'php';

    #[Session]
    public string $country = '';

    #[Session]
    public ?int $minimumRepos = 10;

    #[Session]
    public ?int $minimumFollowers = 5;

    public array $developers = [];

    public array $reviewDrafts = [];

    public ?string $errorMessage = null;

    public bool $hasSearched = false;

    public string $newUserName = '';

    public string $newUserEmail = '';

    public string $newUserPassword = '';

    public string $newUserRole = UserRole::Recruiter->value;

    protected GitHubService $gitHubService;

    public function boot(GitHubService $gitHubService): void
    {
        $this->gitHubService = $gitHubService;
    }

    /**
     * Initialize the component and pre-populate search from query string if available.
     *
     * @return void
     */
    public function mount(): void
    {
        abort_unless(auth()->user()?->is_authorized, 403);

        if (request()->has('q')) {
            $this->search = (string) request('q');
            $this->searchDevelopers();
        }
    }

    public function openTab(string $tab): void
    {
        if (! in_array($tab, ['search', 'reviews', 'users', 'metrics'], true)) {
            return;
        }

        if ($tab === 'users' && ! $this->isCto()) {
            abort(403);
        }

        $this->activeTab = $tab;
    }

    public function searchDevelopers(): void
    {
        $this->developers = [];
        $this->reviewDrafts = [];
        $this->errorMessage = null;
        $this->hasSearched = false;

        $this->validate($this->searchRules());

        $this->hasSearched = true;

        try {
            $developers = $this->gitHubService->searchDevelopers(
                search: $this->search,
                username: $this->username,
                language: $this->language,
                country: $this->country,
                minimumRepos: $this->minimumRepos,
                minimumFollowers: $this->minimumFollowers,
            );

            $this->developers = $this->applyPanelFilters($developers);
            $this->fillReviewDrafts();
            $this->activeTab = 'search';
        } catch (Throwable) {
            $this->developers = [];
            $this->errorMessage = 'Nao foi possivel buscar desenvolvedores no GitHub agora.';
        }
    }

    public function saveReview(int $githubId): void
    {
        $developer = collect($this->developers)->firstWhere('github_id', $githubId);
        abort_if($developer === null, 404);

        $this->validate([
            "reviewDrafts.{$githubId}.overall_rating" => ['required', 'integer', 'between:1,5'],
            "reviewDrafts.{$githubId}.status" => ['required', Rule::in(DeveloperReviewStatus::values())],
            "reviewDrafts.{$githubId}.notes" => ['nullable', 'string', 'max:1000'],
        ]);

        DeveloperReview::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'github_id' => $githubId,
            ],
            [
                'developer_login' => $developer['login'],
                'developer_name' => $developer['name'] ?? $developer['login'],
                'evaluation_score' => $developer['evaluation_score'],
                'html_url' => $developer['html_url'],
                'notes' => $this->reviewDrafts[$githubId]['notes'] ?? null,
                'overall_rating' => (int) $this->reviewDrafts[$githubId]['overall_rating'],
                'status' => $this->reviewDrafts[$githubId]['status'],
            ],
        );

        session()->flash('status', 'Avaliacao salva no CRM do CTO.');
    }

    public function createAuthorizedUser(): void
    {
        $this->ensureCto();

        $validated = $this->validate([
            'newUserName' => ['required', 'string', 'max:255'],
            'newUserEmail' => ['required', 'email', 'max:255', 'unique:users,email'],
            'newUserPassword' => ['required', 'string', 'min:8'],
            'newUserRole' => ['required', Rule::in(UserRole::values())],
        ]);

        User::create([
            'name' => $validated['newUserName'],
            'email' => $validated['newUserEmail'],
            'is_authorized' => true,
            'password' => Hash::make($validated['newUserPassword']),
            'role' => $validated['newUserRole'],
        ]);

        $this->reset(['newUserName', 'newUserEmail', 'newUserPassword']);
        $this->newUserRole = UserRole::Recruiter->value;
        session()->flash('status', 'Usuario autorizado criado com sucesso.');
    }

    /**
     * Toggle the authorized status of a user, ensuring at least one active authorized CTO remains.
     *
     * @param int $userId
     * @return void
     */
    public function toggleUserAuthorization(int $userId): void
    {
        $this->ensureCto();

        $user = User::findOrFail($userId);
        abort_if($user->id === auth()->id(), 403);

        if ($user->isCto() && $user->is_authorized) {
            $otherCtoExists = User::query()
                ->where('id', '!=', $user->id)
                ->where('role', UserRole::Cto)
                ->where('is_authorized', true)
                ->exists();

            if (! $otherCtoExists) {
                session()->flash('error', 'Deve existir pelo menos um CTO autorizado ativo no sistema.');
                return;
            }
        }

        $user->update([
            'is_authorized' => ! $user->is_authorized,
        ]);
    }

    /**
     * Update the role of a user, ensuring at least one active authorized CTO remains.
     *
     * @param int $userId
     * @param string $role
     * @return void
     */
    public function updateUserRole(int $userId, string $role): void
    {
        $this->ensureCto();
        abort_if(! in_array($role, UserRole::values(), true), 422);

        $user = User::findOrFail($userId);
        abort_if($user->id === auth()->id() && $role !== UserRole::Cto->value, 403);

        if ($user->isCto() && $user->is_authorized && $role !== UserRole::Cto->value) {
            $otherCtoExists = User::query()
                ->where('id', '!=', $user->id)
                ->where('role', UserRole::Cto)
                ->where('is_authorized', true)
                ->exists();

            if (! $otherCtoExists) {
                session()->flash('error', 'Deve existir pelo menos um CTO autorizado ativo no sistema.');
                return;
            }
        }

        $user->update([
            'role' => $role,
        ]);
    }

    protected function searchRules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:39'],
            'language' => ['nullable', 'string', 'max:50'],
            'country' => ['nullable', 'string', 'max:100'],
            'minimumRepos' => ['nullable', 'integer', 'min:0'],
            'minimumFollowers' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function applyPanelFilters(array $developers): array
    {
        return collect($developers)
            ->values()
            ->all();
    }

    protected function fillReviewDrafts(): void
    {
        $ids = collect($this->developers)->pluck('github_id')->all();

        if ($ids === []) {
            return;
        }

        $existingReviews = DeveloperReview::query()
            ->whereBelongsTo(auth()->user())
            ->whereIn('github_id', $ids)
            ->get()
            ->keyBy('github_id');

        foreach ($this->developers as $developer) {
            $review = $existingReviews->get($developer['github_id']);

            $this->reviewDrafts[$developer['github_id']] = [
                'notes' => $review?->notes ?? '',
                'overall_rating' => $review?->overall_rating ?? 3,
                'status' => $review?->status?->value ?? DeveloperReviewStatus::Watchlist->value,
            ];
        }
    }

    protected function reviews(): Collection
    {
        $query = DeveloperReview::query()->with('user')->latest();

        if (! $this->isCto()) {
            $query->whereBelongsTo(auth()->user());
        }

        return $query->get();
    }

    protected function authorizedUsers(): Collection
    {
        return User::query()
            ->orderBy('name')
            ->get()
            ->sortByDesc(fn (User $user): int => $user->isCto() ? 1 : 0)
            ->values();
    }

    protected function metricsGuide(): array
    {
        return [
            ['label' => 'Comunidade', 'weight' => '30 pts', 'description' => 'Volume de seguidores e relevancia comunitaria.'],
            ['label' => 'Entrega Open Source', 'weight' => '30 pts', 'description' => 'Quantidade publica de repositorios como sinal de producao.'],
            ['label' => 'Completude de Perfil', 'weight' => '20 pts', 'description' => 'Bio, empresa, localizacao, blog e identidade preenchida.'],
            ['label' => 'Contato e Confianca', 'weight' => '20 pts', 'description' => 'Links publicos e capacidade de contato para follow-up.'],
        ];
    }

    protected function isCto(): bool
    {
        return auth()->user()?->isCto() ?? false;
    }

    protected function ensureCto(): void
    {
        abort_unless($this->isCto(), 403);
    }

    public function render(): View
    {
        $authorizedUsers = $this->authorizedUsers();
        $reviews = $this->reviews();

        return view('livewire.developer-search', [
            'authorizedUsers' => $authorizedUsers,
            'authorizedUsersCount' => $authorizedUsers->where('is_authorized', true)->count(),
            'isCto' => $this->isCto(),
            'metricDefinitions' => $this->metricsGuide(),
            'reviews' => $reviews,
            'savedReviewsCount' => $reviews->count(),
        ]);
    }
}
