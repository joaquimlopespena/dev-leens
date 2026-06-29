<div class="min-h-screen bg-slate-950 px-4 py-8 text-white sm:px-6 lg:px-8">
    <div class="mx-auto flex max-w-7xl flex-col gap-8">
        <div class="flex flex-col gap-4 rounded-3xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-slate-950/30 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300">CTO Talent Console</p>
                <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">DevLeens</h1>
                <p class="max-w-2xl text-base text-slate-300">
                    Workspace do CTO para encontrar, pontuar e organizar os melhores desenvolvedores open source do mercado.
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-cyan-400/10 bg-slate-950/80 px-4 py-3">
                    <div class="text-xs uppercase tracking-[0.25em] text-slate-500">Resultados Atuais</div>
                    <div class="mt-2 text-2xl font-semibold text-white">{{ count($developers) }}</div>
                </div>
                <div class="rounded-2xl border border-cyan-400/10 bg-slate-950/80 px-4 py-3">
                    <div class="text-xs uppercase tracking-[0.25em] text-slate-500">Avaliacoes CRM</div>
                    <div class="mt-2 text-2xl font-semibold text-white">{{ $savedReviewsCount }}</div>
                </div>
                <div class="rounded-2xl border border-cyan-400/10 bg-slate-950/80 px-4 py-3">
                    <div class="text-xs uppercase tracking-[0.25em] text-slate-500">Acessos Ativos</div>
                    <div class="mt-2 text-2xl font-semibold text-white">{{ $authorizedUsersCount }}</div>
                </div>
            </div>
        </div>

        @session('status')
            <div class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ $value }}
            </div>
        @endsession

        <div class="flex flex-wrap gap-2 border-b border-white/10 pb-3">
            @php
                $tabs = [
                    'search' => 'Buscar Desenvolvedores',
                    'reviews' => 'CRM de Avaliacoes ('.$savedReviewsCount.')',
                    'users' => 'Gerenciar Usuarios',
                    'metrics' => 'Manual & Metricas',
                ];
            @endphp

            @foreach ($tabs as $tab => $label)
                @continue($tab === 'users' && ! $isCto)

                <button
                    type="button"
                    wire:click="openTab('{{ $tab }}')"
                    class="rounded-2xl px-4 py-3 text-sm font-medium transition {{ $activeTab === $tab ? 'bg-cyan-400/10 text-cyan-200 ring-1 ring-cyan-400/30' : 'text-slate-400 hover:bg-white/5 hover:text-slate-200' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @if ($activeTab === 'search')
            <section class="space-y-6">
                <form wire:submit="searchDevelopers" class="rounded-3xl border border-white/10 bg-slate-900/70 p-6 shadow-xl shadow-slate-950/30">
                    <div class="grid gap-4 lg:grid-cols-[1fr_auto]">
                        <label class="sr-only" for="search">Keyword</label>
                        <input
                            id="search"
                            type="text"
                            wire:model.blur="search"
                            placeholder="Keyword, stack or topic (ex: laravel, backend, cli, livewire)"
                            autocomplete="off"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-base text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/40"
                        >
                        <button type="submit" class="rounded-2xl bg-cyan-400 px-6 py-4 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">
                            <span wire:loading.remove wire:target="searchDevelopers">Search</span>
                            <span wire:loading wire:target="searchDevelopers">Searching...</span>
                        </button>
                    </div>

                    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                        <label class="space-y-2 text-sm text-slate-300">
                            <span class="block text-xs uppercase tracking-[0.25em] text-slate-500">Username</span>
                            <input type="text" wire:model.blur="username" placeholder="octocat" autocomplete="off" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                        </label>
                        <label class="space-y-2 text-sm text-slate-300">
                            <span class="block text-xs uppercase tracking-[0.25em] text-slate-500">Language</span>
                            <input type="text" wire:model.blur="language" placeholder="php" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                        </label>
                        <label class="space-y-2 text-sm text-slate-300">
                            <span class="block text-xs uppercase tracking-[0.25em] text-slate-500">Country / Location</span>
                            <input type="text" wire:model.blur="country" placeholder="Brazil" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                        </label>
                        <label class="space-y-2 text-sm text-slate-300">
                            <span class="block text-xs uppercase tracking-[0.25em] text-slate-500">Min Repos</span>
                            <input type="number" min="0" wire:model.blur="minimumRepos" placeholder="10" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                        </label>
                        <label class="space-y-2 text-sm text-slate-300">
                            <span class="block text-xs uppercase tracking-[0.25em] text-slate-500">Min Followers</span>
                            <input type="number" min="0" wire:model.blur="minimumFollowers" placeholder="5" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                        </label>
                    </div>

                    <div class="mt-5 rounded-2xl border border-white/10 bg-slate-950/70 p-4">
                        <div class="space-y-2 text-sm text-slate-400">
                            <div class="text-xs uppercase tracking-[0.25em] text-slate-500">Query atual</div>
                            <p class="font-mono text-cyan-300">
                                {{ filled($search) ? $search.' ' : '' }}{{ filled($username) ? 'user:'.$username.' ' : '' }}{{ filled($language) ? 'language:'.$language.' ' : '' }}{{ filled($country) ? 'location:'.$country.' ' : '' }}{{ $minimumRepos !== null ? 'repos:>'.$minimumRepos.' ' : '' }}{{ $minimumFollowers !== null ? 'followers:>'.$minimumFollowers : '' }}
                            </p>
                            <p>Se a busca completa nao encontrar o usuario informado, o sistema tenta novamente apenas com o login.</p>
                        </div>
                    </div>

                    @if ($errorMessage)
                        <div class="mt-4 rounded-2xl border border-rose-400/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                            {{ $errorMessage }}
                        </div>
                    @endif
                </form>

                @if ($hasSearched && $errorMessage === null && $developers === [])
                    <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6 text-sm text-slate-300">
                        Nenhum desenvolvedor encontrado para os filtros informados.
                    </div>
                @endif

                @if ($developers !== [])
                    <div class="grid gap-5 xl:grid-cols-2">
                        @foreach ($developers as $developer)
                            <article wire:key="developer-{{ $developer['github_id'] }}" class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/80 p-5 shadow-lg shadow-slate-950/30">
                                <div class="flex flex-col gap-5 lg:flex-row">
                                    <div class="mx-auto shrink-0 lg:mx-0">
                                        <img src="{{ $developer['avatar_url'] }}" alt="Avatar de {{ $developer['login'] }}" class="h-24 w-24 rounded-2xl border border-white/10 object-cover object-center">
                                    </div>

                                    <div class="min-w-0 flex-1 space-y-4">
                                        <div class="flex flex-col gap-3 border-b border-white/10 pb-4 lg:flex-row lg:items-start lg:justify-between">
                                            <div class="min-w-0 space-y-2">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h2 class="truncate text-xl font-semibold text-white">{{ $developer['name'] ?: $developer['login'] }}</h2>
                                                    <span class="rounded-full border border-cyan-400/20 px-2 py-1 text-xs text-cyan-300">{{ '@'.$developer['login'] }}</span>
                                                </div>
                                                @if (filled($developer['bio'] ?? null))
                                                    <p class="line-clamp-3 text-sm text-slate-300">{{ $developer['bio'] }}</p>
                                                @endif
                                            </div>

                                            <div class="shrink-0 rounded-2xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-3 text-center">
                                                <div class="text-xs uppercase tracking-[0.25em] text-cyan-200">Score</div>
                                                <div class="mt-1 text-2xl font-semibold text-white">{{ $developer['evaluation_score'] }}</div>
                                                <div class="text-xs text-cyan-200">{{ $developer['evaluation_label'] }}</div>
                                            </div>
                                        </div>

                                        <div class="grid gap-2 text-sm text-slate-300 sm:grid-cols-2">
                                            @if (filled($developer['company'] ?? null))
                                                <p class="truncate">Company: {{ $developer['company'] }}</p>
                                            @endif
                                            @if (filled($developer['location'] ?? null))
                                                <p class="truncate">Location: {{ $developer['location'] }}</p>
                                            @endif
                                            @if (filled($developer['blog'] ?? null))
                                                <p class="truncate">Blog: {{ $developer['blog'] }}</p>
                                            @endif
                                            @if (filled($developer['email'] ?? null))
                                                <p class="truncate">Email: {{ $developer['email'] }}</p>
                                            @endif
                                        </div>

                                        <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-4">
                                            <div class="rounded-2xl bg-white/5 px-3 py-3 text-sm text-slate-200">Followers: <span class="font-semibold text-white">{{ $developer['followers'] ?? 0 }}</span></div>
                                            <div class="rounded-2xl bg-white/5 px-3 py-3 text-sm text-slate-200">Repos: <span class="font-semibold text-white">{{ $developer['public_repos'] ?? 0 }}</span></div>
                                            <div class="rounded-2xl bg-white/5 px-3 py-3 text-sm text-slate-200">Perfil: <span class="font-semibold text-white">{{ $developer['profile_completeness'] }}%</span></div>
                                            <div class="rounded-2xl bg-white/5 px-3 py-3 text-sm text-slate-200">Contato: <span class="font-semibold text-white">{{ $developer['contact_score'] }}/15</span></div>
                                        </div>

                                        <div class="grid gap-2 text-xs text-slate-400 sm:grid-cols-2 xl:grid-cols-4">
                                            <div>Comunidade: <span class="text-cyan-300">{{ $developer['community_score'] }}/30</span></div>
                                            <div>Entrega: <span class="text-cyan-300">{{ $developer['repository_score'] }}/30</span></div>
                                            <div>Completude: <span class="text-cyan-300">{{ $developer['completeness_score'] }}/20</span></div>
                                            <div>Confianca: <span class="text-cyan-300">{{ $developer['contact_score'] + 5 }}/20</span></div>
                                        </div>

                                        <div class="rounded-2xl border border-white/10 bg-slate-950/70 p-4">
                                            <div class="mb-3 flex items-center justify-between gap-3">
                                                <h3 class="text-sm font-semibold text-white">Avaliacao do CTO / Equipe</h3>
                                                <a href="{{ $developer['html_url'] }}" target="_blank" rel="noreferrer" class="text-sm text-cyan-300 transition hover:text-cyan-200">View profile</a>
                                            </div>

                                            <div class="grid gap-3 md:grid-cols-[160px_180px_1fr]">
                                                <label class="space-y-2 text-sm text-slate-300">
                                                    <span>Nota Interna</span>
                                                    <select wire:model.live="reviewDrafts.{{ $developer['github_id'] }}.overall_rating" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                                                        @for ($rating = 1; $rating <= 5; $rating++)
                                                            <option value="{{ $rating }}">{{ $rating }}/5</option>
                                                        @endfor
                                                    </select>
                                                </label>

                                                <label class="space-y-2 text-sm text-slate-300">
                                                    <span>Status</span>
                                                    <select wire:model.live="reviewDrafts.{{ $developer['github_id'] }}.status" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                                                        @foreach (App\Enums\DeveloperReviewStatus::cases() as $status)
                                                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>

                                                <label class="space-y-2 text-sm text-slate-300">
                                                    <span>Notas de avaliacao</span>
                                                    <textarea wire:model.blur="reviewDrafts.{{ $developer['github_id'] }}.notes" rows="3" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30"></textarea>
                                                </label>
                                            </div>

                                            <div class="mt-3 flex justify-end">
                                                <button type="button" wire:click="saveReview({{ $developer['github_id'] }})" class="rounded-xl bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">
                                                    Salvar avaliacao
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        @if ($activeTab === 'reviews')
            <section class="space-y-4">
                <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
                    <h2 class="text-xl font-semibold text-white">CRM de Avaliacoes</h2>
                    <p class="mt-2 text-sm text-slate-400">Centralize os candidatos que ja receberam parecer da equipe.</p>
                </div>

                @if ($reviews->isEmpty())
                    <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6 text-sm text-slate-300">
                        Nenhuma avaliacao registrada ainda.
                    </div>
                @endif

                <div class="grid gap-4 xl:grid-cols-2">
                    @foreach ($reviews as $review)
                        <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-semibold text-white">{{ $review->developer_name ?: $review->developer_login }}</h3>
                                    <p class="text-sm text-cyan-300">{{ '@'.$review->developer_login }}</p>
                                </div>
                                <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs text-cyan-200">
                                    {{ $review->status->label() }}
                                </span>
                            </div>

                            <div class="mt-4 grid gap-2 text-sm text-slate-300 sm:grid-cols-2">
                                <p>Avaliador: {{ $review->user->name }}</p>
                                <p>Nota: {{ $review->overall_rating }}/5</p>
                                <p>Score GitHub: {{ $review->evaluation_score ?? 'N/A' }}</p>
                                <p>Atualizado: {{ $review->updated_at->diffForHumans() }}</p>
                            </div>

                            @if (filled($review->notes))
                                <p class="mt-4 rounded-2xl bg-slate-950/80 p-4 text-sm text-slate-300">{{ $review->notes }}</p>
                            @endif

                            @if (filled($review->html_url))
                                <div class="mt-4">
                                    <a href="{{ $review->html_url }}" target="_blank" rel="noreferrer" class="text-sm text-cyan-300 transition hover:text-cyan-200">Abrir perfil no GitHub</a>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($activeTab === 'users' && $isCto)
            <section class="grid gap-5 xl:grid-cols-[1.1fr_1fr]">
                <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
                    <h2 class="text-xl font-semibold text-white">Adicionar usuario autorizado</h2>
                    <p class="mt-2 text-sm text-slate-400">O CTO cria os acessos da equipe para apoiar a busca e triagem.</p>

                    <div class="mt-5 grid gap-4">
                        <label class="space-y-2 text-sm text-slate-300">
                            <span>Nome</span>
                            <input type="text" wire:model.blur="newUserName" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                        </label>
                        <label class="space-y-2 text-sm text-slate-300">
                            <span>E-mail corporativo</span>
                            <input type="email" wire:model.blur="newUserEmail" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                        </label>
                        <div class="grid gap-4 md:grid-cols-2">
                            <label class="space-y-2 text-sm text-slate-300">
                                <span>Senha inicial</span>
                                <input type="password" wire:model.blur="newUserPassword" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                            </label>
                            <label class="space-y-2 text-sm text-slate-300">
                                <span>Papel</span>
                                <select wire:model.live="newUserRole" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                                    @foreach (App\Enums\UserRole::cases() as $role)
                                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button type="button" wire:click="createAuthorizedUser" class="rounded-xl bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">
                            Criar acesso autorizado
                        </button>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
                    <h2 class="text-xl font-semibold text-white">Equipe autorizada</h2>
                    <div class="mt-5 space-y-3">
                        @foreach ($authorizedUsers as $authorizedUser)
                            <div class="rounded-2xl border border-white/10 bg-slate-950/70 p-4">
                                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                                    <div>
                                        <div class="font-semibold text-white">{{ $authorizedUser->name }}</div>
                                        <div class="text-sm text-slate-400">{{ $authorizedUser->email }}</div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $authorizedUser->is_authorized ? 'bg-emerald-500/10 text-emerald-200' : 'bg-rose-500/10 text-rose-200' }}">
                                            {{ $authorizedUser->is_authorized ? 'Acesso ativo' : 'Bloqueado' }}
                                        </span>

                                        <select wire:change="updateUserRole({{ $authorizedUser->id }}, $event.target.value)" class="rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm text-white focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/30">
                                            @foreach (App\Enums\UserRole::cases() as $role)
                                                <option value="{{ $role->value }}" @selected($authorizedUser->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>

                                        @if ($authorizedUser->id !== auth()->id())
                                            <button type="button" wire:click="toggleUserAuthorization({{ $authorizedUser->id }})" class="rounded-xl border border-white/10 px-3 py-2 text-sm text-slate-300 transition hover:border-cyan-300 hover:text-cyan-200">
                                                {{ $authorizedUser->is_authorized ? 'Suspender' : 'Reativar' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($activeTab === 'metrics')
            <section class="space-y-5">
                <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
                    <h2 class="text-xl font-semibold text-white">Manual de avaliacao</h2>
                    <p class="mt-2 max-w-3xl text-sm text-slate-400">
                        O score interno de DevLeens prioriza relevancia comunitaria, consistencia de entrega open source e qualidade de perfil para apoio rapido a decisao do CTO.
                    </p>
                </div>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($metricDefinitions as $metric)
                        <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-5">
                            <div class="text-xs uppercase tracking-[0.25em] text-cyan-300">{{ $metric['weight'] }}</div>
                            <h3 class="mt-3 text-lg font-semibold text-white">{{ $metric['label'] }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ $metric['description'] }}</p>
                        </article>
                    @endforeach
                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6 text-sm text-slate-300">
                    <p>Filtros recomendados para o CTO:</p>
                    <ul class="mt-3 space-y-2 text-slate-400">
                        <li>Use <span class="text-cyan-300">language</span> e <span class="text-cyan-300">country</span> para recortar a busca por stack e regiao.</li>
                        <li>Ajuste <span class="text-cyan-300">min repos</span> e <span class="text-cyan-300">min followers</span> para priorizar perfis com mais historico publico.</li>
                        <li>Use o <span class="text-cyan-300">CRM de Avaliacoes</span> para consolidar pareceres entre CTO e recrutadores.</li>
                    </ul>
                </div>
            </section>
        @endif
    </div>
</div>
