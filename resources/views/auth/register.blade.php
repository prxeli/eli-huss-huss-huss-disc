
<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#080D1C] px-4 py-12">
        <div class="w-full max-w-md bg-[#101A35] rounded-2xl p-8 shadow-2xl border border-blue-900/40">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white tracking-wider">
                    ELI HUSS HUSS HUSS DISC
                </h1>
                <p class="text-[#75AAFF] mt-3">
                    Join the music collection.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <x-input-label for="name" value="Full Name" class="text-blue-200" />
                    <x-text-input
                        id="name"
                        class="block mt-1 w-full bg-[#080D1C] border-blue-900 text-white focus:border-[#3478ED] focus:ring-[#3478ED]"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-5">
                    <x-input-label for="email" value="Email Address" class="text-blue-200" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full bg-[#080D1C] border-blue-900 text-white focus:border-[#3478ED] focus:ring-[#3478ED]"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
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
                        autocomplete="new-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-5">
                    <x-input-label for="password_confirmation" value="Confirm Password" class="text-blue-200" />
                    <x-text-input
                        id="password_confirmation"
                        class="block mt-1 w-full bg-[#080D1C] border-blue-900 text-white focus:border-[#3478ED] focus:ring-[#3478ED]"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="mt-7">
                    <x-primary-button class="w-full justify-center bg-[#3478ED] hover:bg-[#75AAFF] text-white py-3">
                        Create Account
                    </x-primary-button>
                </div>
            </form>

            <div class="text-center mt-7">
                <p class="text-blue-200 text-sm">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-[#75AAFF] font-semibold hover:text-white underline">
                        Log in here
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
