<?php

declare(strict_types=1);

use App\Livewire\Actions\Logout;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Mount the component and check if user is already authorized.
     *
     * If they are authorized, redirect them back to the developer index.
     *
     * @return void
     */
    public function mount(): void
    {
        if (auth()->user()?->is_authorized) {
            $this->redirect(route('developers.index'), navigate: true);
        }
    }

    /**
     * Log the current user out of the application.
     *
     * @param \App\Livewire\Actions\Logout $logout
     * @return void
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="space-y-6 text-center">
    <div class="space-y-2">
        <div class="flex justify-center text-cyan-300">
            <x-application-logo class="h-16 w-16 fill-current text-indigo-400" />
        </div>
        <h1 class="text-3xl font-semibold tracking-tight text-white">Acesso Pendente</h1>
        <p class="text-sm font-medium uppercase tracking-[0.24em] text-indigo-300">Aguardando Autorização</p>
    </div>

    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-slate-350 leading-relaxed space-y-4">
        <p>
            Olá, <strong class="text-white">{{ auth()->user()->name }}</strong>! Seu cadastro foi realizado com sucesso como <strong>Recrutador</strong>.
        </p>
        <p>
            Para garantir a segurança das informações de nossa base de desenvolvedores, seu acesso à listagem e ao painel precisa ser pré-autorizado pelo <strong>CTO</strong> da plataforma.
        </p>
        <p class="text-xs text-slate-400 border-t border-white/5 pt-4">
            Assim que seu acesso for autorizado, você poderá visualizar o painel normalmente ao recarregar a página.
        </p>
    </div>

    <div class="flex flex-col gap-3">
        <button wire:click="logout" class="w-full justify-center rounded-2xl border-0 bg-indigo-600 px-5 py-4 text-base font-medium normal-case tracking-normal text-white hover:bg-indigo-500 focus:bg-indigo-500 active:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
            Voltar para o Login (Sair)
        </button>
    </div>
</div>
