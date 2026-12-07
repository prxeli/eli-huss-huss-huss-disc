
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-bold text-xl text-white tracking-wide">
                MY DASHBOARD
            </h2>

            <span class="text-sm text-blue-300">
                Welcome, {{ Auth::user()->name }}!
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#080D1C] py-12 px-4">
        <div class="max-w-7xl mx-auto">

            <!-- Welcome Section -->
            <div class="bg-[#101A35] rounded-2xl p-8 md:p-10 border border-blue-900/40 shadow-xl mb-8">

                <p class="text-[#75AAFF] uppercase tracking-widest text-sm mb-4">
                    ELI HUSS HUSS HUSS DISC
                </p>

                <h1 class="text-3xl md:text-4xl font-bold text-white leading-tight mb-5">
                    Welcome to your music space.
                </h1>

                <p class="text-blue-200 leading-relaxed max-w-2xl mb-8">
                    Your music collection starts here. Explore albums,
                    discover records, and keep track of your collection.
                </p>

                <a href="{{ route('products.index') }}"
                   class="inline-block bg-[#3478ED] hover:bg-[#75AAFF] text-white font-semibold px-7 py-3 rounded-lg transition duration-300">
                    Explore Collection
                </a>

            </div>

            <!-- Quick Links -->
            <h2 class="text-white text-xl font-bold mb-5 tracking-wide">
                QUICK LINKS
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Shop -->
                <a href="{{ route('products.index') }}"
                   class="bg-[#101A35] border border-blue-900/40 rounded-xl p-6 hover:border-[#3478ED] hover:-translate-y-1 transition duration-300">

                    <h3 class="text-[#75AAFF] text-lg font-bold mb-2">
                        Shop
                    </h3>

                    <p class="text-blue-200 text-sm leading-relaxed">
                        Browse all available albums and records.
                    </p>
                </a>

                <!-- Categories -->
                <a href="{{ route('categories.index') }}"
                   class="bg-[#101A35] border border-blue-900/40 rounded-xl p-6 hover:border-[#3478ED] hover:-translate-y-1 transition duration-300">

                    <h3 class="text-[#75AAFF] text-lg font-bold mb-2">
                        Categories
                    </h3>

                    <p class="text-blue-200 text-sm leading-relaxed">
                        Explore your music by category.
                    </p>
                </a>

                <!-- Profile -->
                <a href="{{ route('profile.edit') }}"
                   class="bg-[#101A35] border border-blue-900/40 rounded-xl p-6 hover:border-[#3478ED] hover:-translate-y-1 transition duration-300">

                    <h3 class="text-[#75AAFF] text-lg font-bold mb-2">
                        My Profile
                    </h3>

                    <p class="text-blue-200 text-sm leading-relaxed">
                        Manage your account information.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
