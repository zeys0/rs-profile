<x-layouts.app-auths>
    <x-slot name="title">
        Register
    </x-slot>

    <div class="max-w-md w-full rounded-2xl overflow-hidden shadow-2xl bg-pink-400/10 backdrop-blur-lg border border-white/20 relative">

        <a href="{{ route('home') }}" title="Back to Home" class="absolute top-5 right-5 text-white opacity-70 hover:opacity-100 transition-opacity z-10">
            <i class="fas fa-times text-2xl"></i>
        </a>

        <div class="w-full p-8 text-white">
            <div class="flex justify-center mb-4">
                <img src="{{ asset('assets-logo/logo-rsigm.png') }}" alt="Logo RSIGM Sultan Agung" class="h-16">
            </div>
            <h2 class="text-3xl font-bold text-center mb-4">Create Account</h2>

            @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
                <div class="font-bold">Oops! Something went wrong.</div>
                <ul class="list-disc pl-5 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form class="space-y-2" method="POST" action="{{ route('register') }}">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium mb-1 opacity-80">Full Name</label>
                    <input type="text" id="name" name="name" required autocomplete="name" value="{{ old('name') }}"
                           class="w-full pl-4 pr-4 py-2.5 bg-white/10 border rounded-lg transition @error('name') border-red-500 @else border-transparent @enderror"
                           placeholder="John Doe">
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium mb-1 opacity-80">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="username" value="{{ old('username') }}"
                           class="w-full pl-4 pr-4 py-2.5 bg-white/10 border rounded-lg transition @error('username') border-red-500 @else border-transparent @enderror"
                           placeholder="johndoe">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1 opacity-80">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="email" value="{{ old('email') }}"
                           class="w-full pl-4 pr-4 py-2.5 bg-white/10 border rounded-lg transition @error('email') border-red-500 @else border-transparent @enderror"
                           placeholder="your@email.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1 opacity-80">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                           class="w-full pl-4 pr-4 py-2.5 bg-white/10 border rounded-lg transition @error('password') border-red-500 @else border-transparent @enderror"
                           placeholder="••••••••">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-1 opacity-80">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                           class="w-full pl-4 pr-4 py-2.5 bg-white/10 border rounded-lg transition"
                           placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-white text-accent py-3 px-4 rounded-lg font-semibold !mt-4">
                    Register
                </button>
            </form>

            <div class="mt-4 text-center text-sm opacity-80">
                <p>Already have an account? <a href="{{ route('login') }}" class="font-medium hover:underline hover:opacity-100">Sign In</a></p>
            </div>
        </div>
    </div>
</x-layouts.app-auths>