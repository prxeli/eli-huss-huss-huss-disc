<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#080D1C] px-4 py-12">
        <div class="w-full max-w-md bg-[#101A35] rounded-2xl p-8 shadow-2xl border border-blue-900/40">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white tracking-wider">
                    ELI HUSS HUSS HUSS DISC
                </h1>
                <p class="text-[#75AAFF] mt-3">
                    Welcome back, music lover.
                </p>
            </div>

            <x-auth-session-status class="mb-4 text-blue-300" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-input-label for="email" value="Email Address" class="text-blue-200" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full bg-[#080D1C] border-blue-900 text-white focus:border-[#3478ED] focus:ring-[#3478ED]"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-5">
                    <x-input-label for="password" value="Password" class="text-blue-200" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full bg-[#080D1C] border-blue-900 text-white focus:border-[#3478ED] focus:ring-[#3478ED]"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="block mt-5">
                    <label for="remember_me" class="inline-flex items-center">
                        <input
                            id="remember_me"
                            type="checkbox"
                            class="rounded border-blue-700 bg-[#080D1C] text-[#3478ED] focus:ring-[#3478ED]"
                            name="remember"
                        >
                        <span class="ms-2 text-sm text-blue-200">Remember me</span>
                    </label>
                </div>

                <div class="mt-7">
                    <x-primary-button class="w-full justify-center bg-[#3478ED] hover:bg-[#75AAFF] text-white py-3">
                        Log In
                    </x-primary-button>
                </div>
            </form>

            <div class="text-center mt-7">
                <p class="text-blue-200 text-sm">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-[#75AAFF] font-semibold hover:text-white underline">
                        Register here
                    </a>
                </p>
            </div>

            <div class="text-center mt-6">
                <a href="{{ url('/') }}" class="text-sm text-blue-300 hover:text-white">
                    ← Back to Home
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
