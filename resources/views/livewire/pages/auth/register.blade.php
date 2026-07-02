<?php

declare(strict_types=1);

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $isFirstUser = false;

    public function mount(): void
    {
        $this->isFirstUser = ! User::query()->exists();
    }

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['is_authorized'] = $this->isFirstUser;
        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = $this->isFirstUser
            ? UserRole::Cto
            : UserRole::Recruiter;

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-8">
    <div class="space-y-6">
        <a href="/" class="inline-flex items-center gap-3 text-white/90" wire:navigate>
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/10 bg-[#3a4257]">
                <x-application-logo class="h-8 w-8 fill-current text-indigo-400" />
            </span>
            <span class="text-2xl font-semibold tracking-tight">DevLeens</span>
        </a>

        <div class="space-y-3">
            <h1 class="text-4xl font-semibold tracking-tight text-white">Criar sua conta</h1>
            <p class="text-sm font-medium uppercase tracking-[0.24em] text-indigo-300">
                {{ $isFirstUser ? 'Criar primeiro acesso' : 'Novo cadastro' }}
            </p>
            <p class="text-lg text-slate-300">Preencha seus dados para criar o acesso ao painel.</p>
        </div>
    </div>

    <form wire:submit="register" class="space-y-6">
        <div class="space-y-5">
            <div>
                <x-text-input
                    wire:model="name"
                    id="name"
                    class="block w-full rounded-2xl border border-white/20 bg-transparent px-5 py-4 text-base text-white placeholder:text-slate-400 focus:border-indigo-400 focus:ring-indigo-400"
                    type="text"
                    name="name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nome"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-rose-300" />
            </div>

            <div>
                <x-text-input
                    wire:model="email"
                    id="email"
                    class="block w-full rounded-2xl border border-white/20 bg-transparent px-5 py-4 text-base text-white placeholder:text-slate-400 focus:border-indigo-400 focus:ring-indigo-400"
                    type="email"
                    name="email"
                    required
                    autocomplete="username"
                    placeholder="E-mail"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-300" />
            </div>

            <div>
                <x-text-input
                    wire:model="password"
                    id="password"
                    class="block w-full rounded-2xl border border-white/20 bg-transparent px-5 py-4 text-base text-white placeholder:text-slate-400 focus:border-indigo-400 focus:ring-indigo-400"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Senha"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-300" />
            </div>

            <div>
                <x-text-input
                    wire:model="password_confirmation"
                    id="password_confirmation"
                    class="block w-full rounded-2xl border border-white/20 bg-transparent px-5 py-4 text-base text-white placeholder:text-slate-400 focus:border-indigo-400 focus:ring-indigo-400"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirmar senha"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-rose-300" />
            </div>
        </div>

        <p class="text-sm text-slate-300">Sua senha deve ter pelo menos 8 caracteres.</p>

        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-4 text-sm leading-6 text-slate-200">
            {{ $isFirstUser
                ? 'O primeiro usuario recebe acesso autorizado como CTO e passa a administrar o ambiente a partir do dashboard.'
                : 'Novas contas sao criadas com perfil de recrutador e acesso ativo ao painel.'
            }}
        </div>

        <x-primary-button class="w-full justify-center rounded-2xl border-0 bg-indigo-500 px-5 py-4 text-base font-medium normal-case tracking-normal text-white hover:bg-indigo-400 focus:bg-indigo-400 active:bg-indigo-600 focus:ring-indigo-400 dark:bg-indigo-500 dark:text-white dark:hover:bg-indigo-400 dark:focus:bg-indigo-400 dark:active:bg-indigo-600 dark:focus:ring-indigo-400 dark:focus:ring-offset-[#31384a]">
            Criar conta
        </x-primary-button>

        <div class="border-t border-white/20 pt-6 text-center text-base text-slate-300">
            <span>Ja tem uma conta?</span>
            <a class="font-semibold text-white transition hover:text-indigo-300" href="{{ route('login') }}" wire:navigate>
                Entrar
            </a>
        </div>
    </form>
</div>
