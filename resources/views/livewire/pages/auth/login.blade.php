<?php
use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;
    public bool $showPassword = false; // State untuk fitur Show/Hide Password

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    // Fungsi untuk mengubah (toggle) visibilitas password
    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }
}; ?>

<div>
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#2a2a2a] border border-outline-variant/50 shadow-inner mb-6">
            <span class="material-symbols-outlined text-[32px] text-primary" style="font-variation-settings: 'FILL' 1;">mosque</span>
        </div>
        <h1 class="font-display-lg text-4xl text-primary tracking-tight mb-2 drop-shadow-[0_0_15px_rgba(89,222,155,0.2)]">
            Qurban Majestik
        </h1>
        <p class="font-label-sm text-xs text-secondary tracking-[0.3em] uppercase">
            Urban Royalty Ed.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-6">

        <div class="relative group">
            <label for="email" class="sr-only">Email Panitia</label>
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <span class="material-symbols-outlined text-gray-500 group-focus-within:text-primary transition-colors">badge</span>
            </div>
            <input wire:model="form.email" id="email" type="email" required autofocus autocomplete="username"
                class="block w-full pl-12 pr-4 py-4 bg-[#0e0e0e]/50 border border-outline-variant/50 rounded-lg text-white placeholder:text-gray-500 font-body-lg focus:ring-1 focus:ring-primary focus:border-primary focus:bg-[#0e0e0e] transition-all shadow-inner"
                placeholder="Email Panitia">
            @error('form.email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="relative group">
            <label for="password" class="sr-only">Password</label>
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <span class="material-symbols-outlined text-gray-500 group-focus-within:text-primary transition-colors">lock</span>
            </div>

            <input wire:model="form.password" id="password" type="{{ $showPassword ? 'text' : 'password' }}" required autocomplete="current-password"
                class="block w-full pl-12 pr-12 py-4 bg-[#0e0e0e]/50 border border-outline-variant/50 rounded-lg text-white placeholder:text-gray-500 font-body-lg focus:ring-1 focus:ring-primary focus:border-primary focus:bg-[#0e0e0e] transition-all shadow-inner"
                placeholder="Password">

            <button wire:click="togglePassword" type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-white focus:outline-none">
                <span class="material-symbols-outlined text-[20px]">{{ $showPassword ? 'visibility_off' : 'visibility' }}</span>
            </button>

            @error('form.password') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-between items-center pt-2">
            <div class="flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-outline-variant/50 bg-[#0e0e0e] text-primary focus:ring-primary/50">
                <label for="remember" class="ml-2 font-label-sm text-xs text-gray-400">Ingat Saya</label>
            </div>
            @if (Route::has('password.request'))
                <a class="font-label-sm text-xs text-gray-400 hover:text-primary transition-colors" href="{{ route('password.request') }}" wire:navigate>
                    Lupa Password?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full relative group overflow-hidden rounded-lg bg-primary mt-6 shadow-[0_0_20px_rgba(89,222,155,0.3)] hover:shadow-[0_0_30px_rgba(89,222,155,0.5)] transition-all duration-300 active:translate-y-[2px]">
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-[#006d43]/30"></div>

            <div class="relative py-4 px-6 flex items-center justify-center gap-2 text-[#00331d] font-title-md font-bold">
                Masuk Portal Panitia
                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">login</span>

                <svg wire:loading wire:target="login" class="animate-spin h-5 w-5 text-[#00331d] absolute right-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </button>

    </form>
</div>
