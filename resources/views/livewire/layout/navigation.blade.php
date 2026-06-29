<?php

declare(strict_types=1);

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="border-b border-cyan-400/10 bg-slate-950/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('developers.index') }}" wire:navigate class="flex items-center gap-3 text-cyan-300">
                    <span class="text-sm font-semibold uppercase tracking-[0.3em]">DevLeens</span>
                </a>

                <div class="hidden items-center gap-4 sm:flex">
                    <x-nav-link :href="route('developers.index')" :active="request()->routeIs('developers.*') || request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Painel do CTO') }}
                    </x-nav-link>

                    <x-nav-link :href="route('profile')" :active="request()->routeIs('profile')" wire:navigate>
                        {{ __('Perfil') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                    {{ auth()->user()->role->label() }}
                </span>
                <div class="text-right">
                    <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-slate-400">{{ auth()->user()->email }}</div>
                </div>
                <button wire:click="logout" class="rounded-xl border border-white/10 px-3 py-2 text-sm text-slate-300 transition hover:border-cyan-300 hover:text-cyan-200">
                    Sair
                </button>
            </div>

            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-400 hover:bg-slate-900 hover:text-slate-200 sm:hidden">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-cyan-400/10 sm:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-responsive-nav-link :href="route('developers.index')" :active="request()->routeIs('developers.*') || request()->routeIs('dashboard')" wire:navigate>
                {{ __('Painel do CTO') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile')" :active="request()->routeIs('profile')" wire:navigate>
                {{ __('Perfil') }}
            </x-responsive-nav-link>
        </div>

        <div class="border-t border-cyan-400/10 px-4 py-4">
            <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
            <div class="text-xs text-slate-400">{{ auth()->user()->email }}</div>
            <div class="mt-3">
                <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                    {{ auth()->user()->role->label() }}
                </span>
            </div>
            <button wire:click="logout" class="mt-4 w-full rounded-xl border border-white/10 px-3 py-2 text-left text-sm text-slate-300 transition hover:border-cyan-300 hover:text-cyan-200">
                Sair
            </button>
        </div>
    </div>
</nav>
