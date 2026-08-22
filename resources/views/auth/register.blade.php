<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Join LinkUp</h2>
            <p class="text-sm text-gray-500 mt-1">Discover meaningful connections today.</p>
        </div>

        <!-- Username -->
        <div>
            <label for="username" class="block font-medium text-sm text-gray-700">Username</label>
            <input id="username" class="block mt-2 w-full rounded-2xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-3 px-4 bg-gray-50 text-gray-900" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" placeholder="cool_person_21" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <label for="email" class="block font-medium text-sm text-gray-700">Email Address</label>
            <input id="email" class="block mt-2 w-full rounded-2xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-3 px-4 bg-gray-50 text-gray-900" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" class="block mt-2 w-full rounded-2xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-3 px-4 bg-gray-50 text-gray-900" type="password" name="password" required autocomplete="new-password" placeholder="Create a strong password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirm Password</label>
            <input id="password_confirmation" class="block mt-2 w-full rounded-2xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-3 px-4 bg-gray-50 text-gray-900" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <div class="mt-8">
            <button type="submit" class="w-full flex justify-center items-center px-4 py-3.5 bg-gradient-to-r from-pink-500 to-indigo-600 border border-transparent rounded-full font-bold text-white uppercase tracking-widest hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-indigo-500/30">
                Create Account
            </button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Already registered? 
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-pink-600 transition-colors">Log In here</a>
            </p>
        </div>
    </form>
</x-guest-layout>