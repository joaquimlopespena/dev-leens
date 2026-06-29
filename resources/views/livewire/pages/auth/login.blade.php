<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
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
            <h1 class="text-4xl font-semibold tracking-tight text-white">Entrar na sua conta</h1>
            <p class="text-lg text-slate-300">Bem-vindo de volta! Preencha seus dados para continuar.</p>
        </div>
    </div>

    <x-auth-session-status class="rounded-2xl border border-emerald-400/25 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200" :status="session('status')" />

    <form wire:submit="login" class="space-y-6">
        <div class="space-y-5">
            <div>
                <x-text-input
                    wire:model="form.email"
                    id="email"
                    class="block w-full rounded-2xl border border-white/20 bg-transparent px-5 py-4 text-base text-white placeholder:text-slate-400 focus:border-indigo-400 focus:ring-indigo-400"
                    type="email"
                    name="email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="E-mail"
                />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2 text-sm text-rose-300" />
            </div>

            <div>
                <x-text-input
                    wire:model="form.password"
                    id="password"
                    class="block w-full rounded-2xl border border-white/20 bg-transparent px-5 py-4 text-base text-white placeholder:text-slate-400 focus:border-indigo-400 focus:ring-indigo-400"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Senha"
                />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2 text-sm text-rose-300" />
            </div>
        </div>

        <div class="flex items-center justify-between gap-4 text-base text-white">
            <label for="remember" class="inline-flex items-center gap-3 text-slate-100">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-white/30 bg-transparent text-indigo-400 shadow-sm focus:ring-indigo-400 focus:ring-offset-0" name="remember">
                <span>Lembrar de mim</span>
            </label>

            @if (Route::has('password.request'))
                <a class="rounded-md font-medium text-white transition hover:text-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-[#31384a]" href="{{ route('password.request') }}" wire:navigate>
                    Esqueceu sua senha?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center rounded-2xl border-0 bg-indigo-500 px-5 py-4 text-base font-medium normal-case tracking-normal text-white hover:bg-indigo-400 focus:bg-indigo-400 active:bg-indigo-600 focus:ring-indigo-400 dark:bg-indigo-500 dark:text-white dark:hover:bg-indigo-400 dark:focus:bg-indigo-400 dark:active:bg-indigo-600 dark:focus:ring-indigo-400 dark:focus:ring-offset-[#31384a]">
            Entrar
        </x-primary-button>
    </form>

    @if (Route::has('register'))
        <div class="border-t border-white/20 pt-6 text-center text-base text-slate-300">
            <span>Ainda nao tem uma conta?</span>
            <a href="{{ route('register') }}" class="font-semibold text-white transition hover:text-indigo-300" wire:navigate>
                Criar conta
            </a>
        </div>
    @endif
</div>
