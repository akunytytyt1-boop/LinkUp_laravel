<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Welcome Back!</h2>
            <p class="text-sm text-gray-500 mt-1">Ready to start swiping again?</p>
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-medium text-sm text-gray-700">Email Address</label>
            <input id="email" class="block mt-2 w-full rounded-2xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-3 px-4 bg-gray-50 text-gray-900 transition-colors" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" class="block mt-2 w-full rounded-2xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-3 px-4 bg-gray-50 text-gray-900 transition-colors" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-pink-600 shadow-sm focus:ring-pink-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-indigo-600 hover:text-pink-600 font-semibold transition-colors" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="mt-8">
            <button type="submit" class="w-full flex justify-center items-center px-4 py-3.5 bg-gradient-to-r from-indigo-600 to-pink-500 border border-transparent rounded-full font-bold text-white uppercase tracking-widest hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-pink-500/30">
                Log In
            </button>
        </div>

        <!-- Sign Up Link -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                New here? 
                <a href="{{ route('register') }}" class="font-bold text-pink-600 hover:text-indigo-600 transition-colors">Create an account</a>
            </p>
        </div>
    </form>
</x-guest-layout>