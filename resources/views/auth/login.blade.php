<x-layouts.app-auths>
    <x-slot name="title">
        Login
    </x-slot>

    <div class="max-w-md w-full rounded-2xl overflow-hidden shadow-2xl bg-pink-400/10 backdrop-blur-lg border border-white/20 relative">

        <a href="{{ route('home') }}" title="Back to Home"
           class="absolute top-5 right-5 text-white opacity-70 hover:opacity-100 transition-opacity z-10">
            <i class="fas fa-times text-2xl"></i>
        </a>

        <div class="w-full p-8 md:p-12 text-white">
            <div class="flex justify-center mb-8">
                <img src="{{ asset('assets-logo/logo-rsigm.png') }}" alt="Logo RSIGM Sultan Agung" class="h-20">
            </div>

            @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form class="space-y-6" method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-medium mb-2 opacity-80">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="far fa-user opacity-70"></i>
                        </div>
                        <input type="text" id="username" name="username" required autocomplete="username" autofocus
                               value="{{ old('username') }}"
                               class="w-full pl-12 pr-4 py-3 bg-white/10 border rounded-lg transition @error('username') border-red-500 @else border-transparent @enderror focus:outline-none focus:ring-2 focus:ring-white focus:bg-white/20"
                               placeholder="masukkan username anda">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-2 opacity-80">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock opacity-70"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                               class="w-full pl-12 pr-12 py-3 bg-white/10 border rounded-lg transition @error('password') border-red-500 @else border-transparent @enderror focus:outline-none focus:ring-2 focus:ring-white focus:bg-white/20"
                               placeholder="••••••••">
                        <button type="button" class="absolute right-4 top-3.5 text-white opacity-70 hover:opacity-100" id="togglePassword">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                               class="h-4 w-4 bg-accent border-gray-300 rounded focus:ring-white focus:ring-offset-gray-900">
                        <label for="remember" class="ml-2 block opacity-80">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-medium hover:underline opacity-80 hover:opacity-100">
                        Forgot password?
                    </a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-white text-accent py-3 px-4 rounded-lg font-semibold hover:bg-opacity-90">
                    Sign In
                </button>
            </form>

            <div class="mt-8 text-center text-sm opacity-80">
                <p>Don't have an account? <a href="{{ route('register') }}" class="font-medium hover:underline hover:opacity-100">Register</a></p>
            </div>
        </div>
    </div>
</x-layouts.app-auths>