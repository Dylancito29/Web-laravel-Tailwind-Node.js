<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-10 text-center">
        <h2 class="text-3xl font-extrabold text-white tracking-tight">
            Welcome back
        </h2>
        <p class="text-sm text-gray-300 mt-2 font-medium">
            Please sign in to your account
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="group">
            <x-input-label for="email" :value="__('Email')" class="font-semibold text-gray-200 group-focus-within:text-purple-400 transition-colors duration-200 block mb-2" />
            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-purple-400 transition-colors duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                </div>
                <input id="email" class="block w-full pl-11 py-3 bg-white/5 border border-white/10 text-white placeholder-gray-400 focus:bg-white/10 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm shadow-inner" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="group">
            <x-input-label for="password" :value="__('Password')" class="font-semibold text-gray-200 group-focus-within:text-purple-400 transition-colors duration-200 block mb-2" />
            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-purple-400 transition-colors duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input id="password" class="block w-full pl-11 py-3 bg-white/5 border border-white/10 text-white placeholder-gray-400 focus:bg-white/10 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm shadow-inner"
                                type="password"
                                name="password"
                                required autocomplete="current-password" placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me and Forgot Password -->
        <div class="flex items-center justify-between mt-6">
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" class="h-4 w-4 bg-white/10 border border-white/20 text-purple-500 focus:ring-purple-500 focus:ring-offset-gray-900 rounded transition duration-200 cursor-pointer form-checkbox">
                <label for="remember_me" class="ml-2 block text-sm text-gray-300 cursor-pointer select-none hover:text-white transition-colors">
                    {{ __('Remember me') }}
                </label>
            </div>

            @if (Route::has('password.request'))
                <div class="text-sm">
                    <a href="{{ route('password.request') }}" class="font-medium text-purple-400 hover:text-purple-300 transition-colors duration-200 cursor-pointer hover:underline">
                        {{ __('Forgot password?') }}
                    </a>
                </div>
            @endif
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full relative flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-purple-500/30 text-sm font-bold text-white bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-900 focus:ring-purple-500 transform transition-all duration-300 hover:scale-[1.02] active:scale-95">
                {{ __('Sign In') }}
            </button>
        </div>
        
        @if (Route::has('register'))
            <p class="mt-8 text-center text-sm text-gray-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-purple-400 hover:text-purple-300 hover:drop-shadow-[0_0_8px_rgba(168,85,247,0.5)] transition duration-200">
                    Sign up now
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
