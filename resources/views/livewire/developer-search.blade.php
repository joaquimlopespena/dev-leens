<div class="min-h-screen bg-[#09090b] px-4 py-8 text-zinc-100 sm:px-6 lg:px-8 font-sans antialiased">
    <div class="mx-auto flex max-w-7xl flex-col gap-8">
        
        <!-- Header Console Panel -->
        <header class="flex flex-col gap-6 rounded-2xl border border-zinc-800/80 bg-zinc-900/30 p-6 backdrop-blur-sm lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="inline-block h-2 w-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-indigo-400">CTO Talent Console</p>
                </div>
                <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">DevLeens</h1>
                <p class="max-w-2xl text-xs text-zinc-400">
                    Workspace do CTO para encontrar, pontuar e organizar os melhores desenvolvedores open source do mercado.
                </p>
            </div>

            <!-- Global Status Counter Cards -->
            <div class="grid gap-3 grid-cols-3 sm:w-auto">
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 px-4 py-2.5 min-w-[100px]">
                    <div class="text-[9px] font-medium uppercase tracking-wider text-zinc-500">Resultados</div>
                    <div class="mt-1 text-xl font-bold text-zinc-100">{{ count($developers) }}</div>
                </div>
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 px-4 py-2.5 min-w-[100px]">
                    <div class="text-[9px] font-medium uppercase tracking-wider text-zinc-500">Avaliações</div>
                    <div class="mt-1 text-xl font-bold text-zinc-100">{{ $savedReviewsCount }}</div>
                </div>
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 px-4 py-2.5 min-w-[100px]">
                    <div class="text-[9px] font-medium uppercase tracking-wider text-zinc-500">Membros</div>
                    <div class="mt-1 text-xl font-bold text-zinc-100">{{ $authorizedUsersCount }}</div>
                </div>
            </div>
        </header>

        <!-- Status Messages -->
        @session('status')
            <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/5 px-4 py-3 text-xs text-emerald-300 flex items-center gap-2">
                <svg class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $value }}</span>
            </div>
        @endsession

        @session('error')
            <div class="rounded-xl border border-rose-500/20 bg-rose-500/5 px-4 py-3 text-xs text-rose-300 flex items-center gap-2">
                <svg class="h-4 w-4 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $value }}</span>
            </div>
        @endsession

        <!-- Navigation Tabs (Pill Style) -->
        <nav class="flex flex-wrap gap-1.5 border-b border-zinc-800/80 pb-3">
            @php
                $tabs = [
                    'search' => 'Buscar Desenvolvedores',
                    'reviews' => 'CRM de Avaliações ('.$savedReviewsCount.')',
                    'users' => 'Gerenciar Usuários',
                    'metrics' => 'Manual & Métricas',
                ];
            @endphp

            @foreach ($tabs as $tab => $label)
                @continue($tab === 'users' && ! $isCto)

                <button
                    type="button"
                    wire:click="openTab('{{ $tab }}')"
                    class="rounded-lg px-3.5 py-2 text-xs font-medium transition-all {{ $activeTab === $tab ? 'bg-zinc-800 text-zinc-100 border border-zinc-700/60' : 'text-zinc-400 hover:text-zinc-200 hover:bg-zinc-900/40' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </nav>

        <!-- Search & Filter Area -->
        @if ($activeTab === 'search')
            <section class="space-y-6">
                <form wire:submit="searchDevelopers" class="rounded-2xl border border-zinc-800 bg-zinc-900/20 p-5 shadow-sm">
                    
                    <!-- Primary Keyword Search Row -->
                    <div class="grid gap-3 lg:grid-cols-[1fr_auto]">
                        <div class="relative">
                            <label class="sr-only" for="search">Palavra-chave</label>
                            <input
                                id="search"
                                type="text"
                                wire:model.blur="search"
                                placeholder="Busca livre: stack, tópicos ou palavras-chave (ex: laravel, vue, cli, microservices)"
                                autocomplete="off"
                                class="w-full rounded-xl border border-zinc-850 bg-zinc-950 px-4 py-3 text-sm text-zinc-100 placeholder:text-zinc-600 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500/20"
                            >
                        </div>
                        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-3 text-xs font-semibold text-white transition hover:bg-indigo-500 active:bg-indigo-700 shadow-sm shadow-indigo-600/10">
                            <span wire:loading.remove wire:target="searchDevelopers">Buscar</span>
                            <span wire:loading wire:target="searchDevelopers">Buscando...</span>
                        </button>
                    </div>

                    <!-- Advanced Parameter Filters -->
                    <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                        <label class="space-y-1">
                            <span class="block text-[10px] font-medium uppercase tracking-wider text-zinc-500">Nome de Usuário</span>
                            <input type="text" wire:model.blur="username" placeholder="octocat" autocomplete="off" class="w-full rounded-lg border border-zinc-850 bg-zinc-950 px-3 py-2 text-xs text-zinc-100 placeholder:text-zinc-600 focus:border-indigo-500 focus:outline-none">
                        </label>
                        <label class="space-y-1">
                            <span class="block text-[10px] font-medium uppercase tracking-wider text-zinc-500">Linguagem</span>
                            <input type="text" wire:model.blur="language" placeholder="php" class="w-full rounded-lg border border-zinc-850 bg-zinc-950 px-3 py-2 text-xs text-zinc-100 placeholder:text-zinc-600 focus:border-indigo-500 focus:outline-none">
                        </label>
                        <label class="space-y-1">
                            <span class="block text-[10px] font-medium uppercase tracking-wider text-zinc-500">País / Cidade</span>
                            <input type="text" wire:model.blur="country" placeholder="Brazil" class="w-full rounded-lg border border-zinc-850 bg-zinc-950 px-3 py-2 text-xs text-zinc-100 placeholder:text-zinc-600 focus:border-indigo-500 focus:outline-none">
                        </label>
                        <label class="space-y-1">
                            <span class="block text-[10px] font-medium uppercase tracking-wider text-zinc-500">Mín. Repositórios</span>
                            <input type="number" min="0" wire:model.blur="minimumRepos" placeholder="10" class="w-full rounded-lg border border-zinc-850 bg-zinc-950 px-3 py-2 text-xs text-zinc-100 placeholder:text-zinc-600 focus:border-indigo-500 focus:outline-none">
                        </label>
                        <label class="space-y-1">
                            <span class="block text-[10px] font-medium uppercase tracking-wider text-zinc-500">Mín. Seguidores</span>
                            <input type="number" min="0" wire:model.blur="minimumFollowers" placeholder="5" class="w-full rounded-lg border border-zinc-850 bg-zinc-950 px-3 py-2 text-xs text-zinc-100 placeholder:text-zinc-600 focus:border-indigo-500 focus:outline-none">
                        </label>
                    </div>

                    <!-- Built Query Debug Info -->
                    <div class="mt-4 rounded-xl bg-zinc-950/60 p-3 border border-zinc-850">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-zinc-400">
                            <div>
                                <span class="text-zinc-500 uppercase tracking-wider text-[9px] font-semibold block sm:inline mr-2">Query construída:</span>
                                <code class="font-mono text-indigo-400 bg-zinc-900 px-1.5 py-0.5 rounded border border-zinc-800">
                                    {{ filled($search) ? $search.' ' : '' }}{{ filled($username) ? 'user:'.$username.' ' : '' }}{{ filled($language) ? 'language:'.$language.' ' : '' }}{{ filled($country) ? 'location:'.$country.' ' : '' }}{{ $minimumRepos !== null ? 'repos:>'.$minimumRepos.' ' : '' }}{{ $minimumFollowers !== null ? 'followers:>'.$minimumFollowers : '' }}
                                </code>
                            </div>
                            <span class="text-[10px] text-zinc-500 italic">Fallback automático para busca por login exato ativado</span>
                        </div>
                    </div>

                    <!-- Search Errors -->
                    @if ($errorMessage)
                        <div class="mt-3 rounded-xl border border-rose-500/20 bg-rose-500/5 px-4 py-2.5 text-xs text-rose-300">
                            {{ $errorMessage }}
                        </div>
                    @endif
                </form>

                <!-- No Results Info -->
                @if ($hasSearched && $errorMessage === null && $developers === [])
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/10 p-6 text-center text-sm text-zinc-400">
                        Nenhum desenvolvedor atendeu aos filtros da pesquisa. Tente expandir os critérios.
                    </div>
                @endif

                <!-- Developer Grid Results -->
                @if ($developers !== [])
                    <div class="grid gap-4 xl:grid-cols-2">
                        @foreach ($developers as $developer)
                            <article wire:key="developer-{{ $developer['github_id'] }}" class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/30 shadow-sm flex flex-col justify-between">
                                
                                <!-- Card Body -->
                                <div class="p-5 space-y-4">
                                    
                                    <!-- Top Row: Avatar & Basic Information -->
                                    <div class="flex items-start gap-4">
                                        <img src="{{ $developer['avatar_url'] }}" alt="Avatar de {{ $developer['login'] }}" class="h-16 w-16 rounded-xl border border-zinc-800 object-cover shrink-0">
                                        
                                        <div class="min-w-0 flex-1 space-y-1">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <h2 class="truncate text-base font-semibold text-white leading-tight">{{ $developer['name'] ?: $developer['login'] }}</h2>
                                                <a href="{{ $developer['html_url'] }}" target="_blank" rel="noreferrer" class="rounded-md bg-zinc-800/80 border border-zinc-700/50 px-1.5 py-0.5 text-[10px] text-zinc-400 hover:text-white transition">
                                                    {{ '@'.$developer['login'] }}
                                                </a>
                                            </div>

                                            @if (filled($developer['bio'] ?? null))
                                                <p class="line-clamp-2 text-xs text-zinc-400 leading-normal">{{ $developer['bio'] }}</p>
                                            @endif
                                        </div>

                                        <!-- Score Indicator -->
                                        <div class="shrink-0 rounded-xl border border-zinc-800 bg-zinc-950 px-3 py-1.5 text-center min-w-[70px]">
                                            <div class="text-[9px] uppercase tracking-wider text-zinc-500">Score</div>
                                            <div class="text-lg font-bold text-indigo-400 leading-tight">{{ $developer['evaluation_score'] }}</div>
                                            <div class="text-[8px] text-zinc-400 font-medium">{{ $developer['evaluation_label'] }}</div>
                                        </div>
                                    </div>

                                    <!-- Middle Row: Metadata Fields -->
                                    <div class="grid gap-x-4 gap-y-1 text-xs text-zinc-400 sm:grid-cols-2 border-t border-zinc-800/60 pt-3">
                                        @if (filled($developer['company'] ?? null))
                                            <p class="truncate text-zinc-400">Company: {{ $developer['company'] }}</p>
                                        @endif
                                        @if (filled($developer['location'] ?? null))
                                            <p class="truncate text-zinc-400">Location: {{ $developer['location'] }}</p>
                                        @endif
                                        @if (filled($developer['blog'] ?? null))
                                            <p class="truncate text-zinc-400">Website: <a href="{{ str_starts_with($developer['blog'], 'http') ? $developer['blog'] : 'https://'.$developer['blog'] }}" target="_blank" rel="noreferrer" class="text-indigo-400 hover:underline">{{ $developer['blog'] }}</a></p>
                                        @endif
                                        @if (filled($developer['email'] ?? null))
                                            <p class="truncate text-zinc-400">E-mail: <span class="text-zinc-300 font-medium">{{ $developer['email'] }}</span></p>
                                        @endif
                                    </div>

                                    <!-- Bottom Row: Subscores Details -->
                                    <div class="grid gap-2 grid-cols-2 sm:grid-cols-4 bg-zinc-950/40 p-2.5 rounded-xl border border-zinc-850/60">
                                        <div class="text-center">
                                            <div class="text-[8px] text-zinc-500 uppercase tracking-wider">Comunidade</div>
                                            <div class="text-xs font-semibold text-zinc-200 mt-0.5">{{ $developer['community_score'] }}/30</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-[8px] text-zinc-500 uppercase tracking-wider">Repositórios</div>
                                            <div class="text-xs font-semibold text-zinc-200 mt-0.5">{{ $developer['repository_score'] }}/30</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-[8px] text-zinc-500 uppercase tracking-wider">Completude</div>
                                            <div class="text-xs font-semibold text-zinc-200 mt-0.5">{{ $developer['profile_completeness'] }}%</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-[8px] text-zinc-500 uppercase tracking-wider">Contato</div>
                                            <div class="text-xs font-semibold text-zinc-200 mt-0.5">{{ $developer['contact_score'] }}/15</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Evaluation CRM Form Footer -->
                                <div class="border-t border-zinc-800 bg-zinc-900/50 p-4 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xs font-bold text-zinc-300 uppercase tracking-wider">Avaliação da Equipe</h3>
                                        <span class="text-[10px] text-zinc-500 italic">Auto-salvamento desativado</span>
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                        <label class="space-y-1">
                                            <span class="text-[10px] font-medium text-zinc-500">Nota Geral</span>
                                            <select wire:model.live="reviewDrafts.{{ $developer['github_id'] }}.overall_rating" class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-2.5 py-1.5 text-xs text-zinc-300 focus:border-indigo-500 focus:outline-none">
                                                @for ($rating = 1; $rating <= 5; $rating++)
                                                    <option value="{{ $rating }}">{{ $rating }} / 5 Estrelas</option>
                                                @endfor
                                            </select>
                                        </label>

                                        <label class="space-y-1">
                                            <span class="text-[10px] font-medium text-zinc-500">Status do Funil</span>
                                            <select wire:model.live="reviewDrafts.{{ $developer['github_id'] }}.status" class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-2.5 py-1.5 text-xs text-zinc-300 focus:border-indigo-500 focus:outline-none">
                                                @foreach (App\Enums\DeveloperReviewStatus::cases() as $status)
                                                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                                @endforeach
                                            </select>
                                        </label>

                                        <label class="space-y-1 sm:col-span-2 lg:col-span-1">
                                            <span class="text-[10px] font-medium text-zinc-500">Observações</span>
                                            <textarea wire:model.blur="reviewDrafts.{{ $developer['github_id'] }}.notes" rows="1" placeholder="Notas de triagem..." class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-2.5 py-1.5 text-xs text-zinc-300 focus:border-indigo-500 focus:outline-none placeholder:text-zinc-700"></textarea>
                                        </label>
                                    </div>

                                    <div class="flex justify-end pt-1">
                                        <button type="button" wire:click="saveReview({{ $developer['github_id'] }})" class="rounded-lg bg-zinc-800 hover:bg-zinc-700 border border-zinc-700/50 px-4 py-2 text-xs font-semibold text-zinc-200 transition">
                                            Salvar avaliacao
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <!-- CRM Reviews Tab -->
        @if ($activeTab === 'reviews')
            <section class="space-y-4">
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900/30 p-5">
                    <h2 class="text-lg font-semibold text-white">CRM de Avaliações Salvas</h2>
                    <p class="mt-1 text-xs text-zinc-400">Histórico de desenvolvedores já avaliados e classificados no pipeline.</p>
                </div>

                @if ($reviews->isEmpty())
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/10 p-6 text-center text-sm text-zinc-500">
                        Nenhuma avaliação registrada no momento.
                    </div>
                @endif

                <div class="grid gap-4 xl:grid-cols-2">
                    @foreach ($reviews as $review)
                        <article class="rounded-2xl border border-zinc-800 bg-zinc-900/30 p-5 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="text-base font-semibold text-white leading-snug">{{ $review->developer_name ?: $review->developer_login }}</h3>
                                        <a href="{{ $review->html_url }}" target="_blank" rel="noreferrer" class="text-xs text-indigo-400 hover:underline leading-tight">
                                            {{ '@'.$review->developer_login }}
                                        </a>
                                    </div>
                                    <span class="rounded-full border border-indigo-500/20 bg-indigo-500/5 px-2.5 py-0.5 text-[10px] font-medium text-indigo-300">
                                        {{ $review->status->label() }}
                                    </span>
                                </div>

                                <div class="grid gap-2 text-xs text-zinc-400 sm:grid-cols-2 border-t border-zinc-850 pt-3">
                                    <div class="flex items-center gap-1">
                                        <span class="text-zinc-500">Avaliador:</span>
                                        <span class="text-zinc-300 font-medium">{{ $review->user->name }}</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="text-zinc-500">Nota:</span>
                                        <span class="text-zinc-300 font-medium">{{ $review->overall_rating }}/5 Estrelas</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="text-zinc-500">Score GitHub:</span>
                                        <span class="text-zinc-300 font-medium">{{ $review->evaluation_score ?? 'N/A' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="text-zinc-500">Avaliado:</span>
                                        <span class="text-zinc-300 font-medium">{{ $review->updated_at->diffForHumans() }}</span>
                                    </div>
                                </div>

                                @if (filled($review->notes))
                                    <div class="rounded-xl bg-zinc-950 p-3.5 border border-zinc-850 text-xs text-zinc-300 leading-relaxed font-light">
                                        {{ $review->notes }}
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Users Management Tab -->
        @if ($activeTab === 'users' && $isCto)
            <section class="grid gap-6 lg:grid-cols-[1.1fr_1fr]">
                
                <!-- Create User Panel -->
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900/30 p-5 h-fit space-y-4">
                    <div>
                        <h2 class="text-lg font-semibold text-white">Adicionar Usuário Autorizado</h2>
                        <p class="mt-1 text-xs text-zinc-400">Crie credenciais para sua equipe de recrutamento.</p>
                    </div>

                    <div class="grid gap-3">
                        <label class="space-y-1">
                            <span class="text-[10px] font-medium uppercase tracking-wider text-zinc-500">Nome Completo</span>
                            <input type="text" wire:model.blur="newUserName" class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-xs text-white focus:border-indigo-500 focus:outline-none">
                        </label>
                        <label class="space-y-1">
                            <span class="text-[10px] font-medium uppercase tracking-wider text-zinc-500">E-mail Corporativo</span>
                            <input type="email" wire:model.blur="newUserEmail" class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-xs text-white focus:border-indigo-500 focus:outline-none">
                        </label>
                        <div class="grid gap-3 md:grid-cols-2">
                            <label class="space-y-1">
                                <span class="text-[10px] font-medium uppercase tracking-wider text-zinc-500">Senha Inicial</span>
                                <input type="password" wire:model.blur="newUserPassword" class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-xs text-white focus:border-indigo-500 focus:outline-none">
                            </label>
                            <label class="space-y-1">
                                <span class="text-[10px] font-medium uppercase tracking-wider text-zinc-500">Papel / Acesso</span>
                                <select wire:model.live="newUserRole" class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-xs text-zinc-300 focus:border-indigo-500 focus:outline-none">
                                    @foreach (App\Enums\UserRole::cases() as $role)
                                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="button" wire:click="createAuthorizedUser" class="rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 text-xs font-semibold shadow-sm transition">
                            Criar Usuário Autorizado
                        </button>
                    </div>
                </div>

                <!-- Active Users List -->
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900/30 p-5 space-y-4">
                    <div>
                        <h2 class="text-lg font-semibold text-white">Equipe com Acesso</h2>
                        <p class="mt-1 text-xs text-zinc-400">Controle o status de acesso e papéis de cada colaborador.</p>
                    </div>

                    <div class="space-y-2.5">
                        @foreach ($authorizedUsers as $authorizedUser)
                            <div class="rounded-xl border border-zinc-800 bg-zinc-950/40 p-4">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <div class="text-xs font-semibold text-white">{{ $authorizedUser->name }}</div>
                                        <div class="text-[11px] text-zinc-500 mt-0.5">{{ $authorizedUser->email }}</div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full px-2 py-0.5 text-[9px] font-semibold tracking-wide {{ $authorizedUser->is_authorized ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-300 border border-rose-500/20' }}">
                                            {{ $authorizedUser->is_authorized ? 'Ativo' : 'Bloqueado' }}
                                        </span>

                                        <select wire:change="updateUserRole({{ $authorizedUser->id }}, $event.target.value)" class="rounded-lg border border-zinc-800 bg-zinc-900 px-2 py-1 text-[11px] text-zinc-300 focus:border-indigo-500 focus:outline-none">
                                            @foreach (App\Enums\UserRole::cases() as $role)
                                                <option value="{{ $role->value }}" @selected($authorizedUser->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>

                                        @if ($authorizedUser->id !== auth()->id())
                                            <button type="button" wire:click="toggleUserAuthorization({{ $authorizedUser->id }})" class="rounded-lg border border-zinc-800 px-2.5 py-1 text-[11px] text-zinc-400 hover:border-zinc-700 hover:text-zinc-200 transition">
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

        <!-- Manual & Metrics Tab -->
        @if ($activeTab === 'metrics')
            <section class="space-y-5">
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900/30 p-5">
                    <h2 class="text-lg font-semibold text-white">Manual e Métricas de Avaliação</h2>
                    <p class="mt-1 text-xs text-zinc-450 leading-relaxed">
                        Para garantir avaliações consistentes e imparciais, o score de DevLeens pontua de 0 a 100 os perfis de desenvolvedores com base em quatro pilares matemáticos extraídos da API pública do GitHub.
                    </p>
                </div>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($metricDefinitions as $metric)
                        <article class="rounded-2xl border border-zinc-800 bg-zinc-900/20 p-5 space-y-3">
                            <div class="inline-block rounded-md bg-indigo-500/10 border border-indigo-500/20 px-2 py-0.5 text-[9px] font-semibold text-indigo-400">
                                Peso: {{ $metric['weight'] }}
                            </div>
                            <h3 class="text-base font-semibold text-white leading-snug">{{ $metric['label'] }}</h3>
                            <p class="text-xs text-zinc-450 leading-normal">{{ $metric['description'] }}</p>
                        </article>
                    @endforeach
                </div>

                <!-- Detailed Explanation of Formula -->
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900/30 p-5 space-y-4">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">Como o cálculo de 0 a 100 funciona:</h3>
                    
                    <div class="grid gap-4 md:grid-cols-2 text-xs leading-relaxed text-zinc-400">
                        <div class="space-y-2">
                            <p class="font-semibold text-zinc-200">1. Comunidade (Máx. 30 pts)</p>
                            <p class="font-light">Calculado em escala logarítmica para evitar distorções com desenvolvedores muito populares. <code class="font-mono text-indigo-400">min(30, log10(seguidores + 1) * 10)</code>.</p>
                            <ul class="list-disc list-inside text-[11px] text-zinc-550 space-y-1">
                                <li>0 seguidores = 0 pts</li>
                                <li>9 seguidores = 10 pts</li>
                                <li>99 seguidores = 20 pts</li>
                                <li>999+ seguidores = 30 pts</li>
                            </ul>
                        </div>
                        <div class="space-y-2">
                            <p class="font-semibold text-zinc-200">2. Entrega Open Source (Máx. 30 pts)</p>
                            <p class="font-light">Calculado de forma linear sobre os repositórios públicos, com teto de 60 repositórios para premiar consistência de produção. <code class="font-mono text-indigo-400">min(30, (repositórios / 60) * 30)</code>.</p>
                            <ul class="list-disc list-inside text-[11px] text-zinc-550 space-y-1">
                                <li>10 repositórios = 5 pts</li>
                                <li>30 repositórios = 15 pts</li>
                                <li>60+ repositórios = 30 pts</li>
                            </ul>
                        </div>
                        <div class="space-y-2">
                            <p class="font-semibold text-zinc-200">3. Completude de Perfil (Máx. 20 pts)</p>
                            <p class="font-light">Mapeia o preenchimento de metadados cruciais no GitHub. Cada sinal preenchido concede +4 pts. Sinais: Nome, Biografia, Empresa, Localização e Website.</p>
                        </div>
                        <div class="space-y-2">
                            <p class="font-semibold text-zinc-200">4. Contato e Confiança (Máx. 20 pts)</p>
                            <p class="font-light">Avalia a facilidade de contato direto com o desenvolvedor. Concede +5 pts para cada canal disponível: Empresa, Website ou E-mail público. Adiciona +5 pts se o link do perfil GitHub estiver ativo.</p>
                        </div>
                    </div>

                    <!-- Label Thresholds -->
                    <div class="mt-4 border-t border-zinc-800/80 pt-4 grid gap-3 sm:grid-cols-4 text-center">
                        <div class="bg-zinc-950 p-3 rounded-xl border border-zinc-850">
                            <span class="text-[9px] uppercase tracking-wider text-zinc-500 font-semibold block">Elite</span>
                            <span class="text-sm font-bold text-emerald-400 mt-1 block">>= 85 Pontos</span>
                        </div>
                        <div class="bg-zinc-950 p-3 rounded-xl border border-zinc-850">
                            <span class="text-[9px] uppercase tracking-wider text-zinc-500 font-semibold block">Forte</span>
                            <span class="text-sm font-bold text-indigo-400 mt-1 block">70 a 84 Pontos</span>
                        </div>
                        <div class="bg-zinc-950 p-3 rounded-xl border border-zinc-850">
                            <span class="text-[9px] uppercase tracking-wider text-zinc-500 font-semibold block">Promissor</span>
                            <span class="text-sm font-bold text-amber-400 mt-1 block">55 a 69 Pontos</span>
                        </div>
                        <div class="bg-zinc-950 p-3 rounded-xl border border-zinc-850">
                            <span class="text-[9px] uppercase tracking-wider text-zinc-500 font-semibold block">Em Observação</span>
                            <span class="text-sm font-bold text-zinc-400 mt-1 block">&lt; 55 Pontos</span>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
</div>
