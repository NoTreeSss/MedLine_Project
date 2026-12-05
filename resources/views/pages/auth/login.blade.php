<x-layouts::auth title="Вход">
    <div class="flex flex-col gap-6">
        <x-auth-header title="Вход в MedLine" description="Введите логин и пароль" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="login"
                label="Логин"
                :value="old('login')"
                type="text"
                required
                autofocus
                autocomplete="username"
            />

            <div class="relative">
                <flux:input
                    name="password"
                    label="Пароль"
                    type="password"
                    required
                    autocomplete="current-password"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute end-0 top-0 text-sm" :href="route('password.request')" wire:navigate>
                        Забыли пароль?
                    </flux:link>
                @endif
            </div>

            <flux:checkbox name="remember" label="Запомнить меня" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">Войти</flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
                <span>Нет аккаунта?</span>
                <flux:link :href="route('register')" wire:navigate>Зарегистрироваться</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
