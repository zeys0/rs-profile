<x-layouts.app-dashboards>
    <div class="space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Profile Information</h2>
            <p class="mt-1 text-sm text-gray-500">Update your account's profile information and email address.</p>
            <div class="mt-6 bg-white p-6 rounded-lg shadow-sm">
                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('patch')
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                               class="mt-1 block w-full border-0 border-b-2 border-gray-200 bg-gray-50 focus:ring-0 focus:border-accent transition">
                        @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="mt-1 block w-full border-0 border-b-2 border-gray-200 bg-gray-50 focus:ring-0 focus:border-accent transition">
                        @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-6 py-2 bg-accent text-white rounded-full font-semibold hover:bg-pink-700 transition shadow-sm">Save Changes</button>
                        @if (session('status') === 'profile-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition class="text-sm text-gray-600">Saved.</p>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-gray-800">Update Password</h2>
            <p class="mt-1 text-sm text-gray-500">Ensure your account is using a long, random password to stay secure.</p>
            <div class="mt-6 bg-white p-6 rounded-lg shadow-sm">
                <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('put')
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                        <input type="password" name="current_password" id="current_password"
                               class="mt-1 block w-full border-0 border-b-2 border-gray-200 bg-gray-50 focus:ring-0 focus:border-accent transition">
                        @error('current_password', 'updatePassword') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                        <input type="password" name="password" id="password"
                               class="mt-1 block w-full border-0 border-b-2 border-gray-200 bg-gray-50 focus:ring-0 focus:border-accent transition">
                        @error('password', 'updatePassword') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="mt-1 block w-full border-0 border-b-2 border-gray-200 bg-gray-50 focus:ring-0 focus:border-accent transition">
                    </div>
                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-6 py-2 bg-accent text-white rounded-full font-semibold hover:bg-pink-700 transition shadow-sm">Save Changes</button>
                        @if (session('status') === 'password-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition class="text-sm text-gray-600">Saved.</p>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-red-700">Delete Account</h2>
            <p class="mt-1 text-sm text-gray-600">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
            <div class="mt-6 bg-red-50 p-6 rounded-lg">
                <p class="text-sm text-red-800">This action cannot be undone. Please be certain before proceeding.</p>
                <button type="button" @click="confirmingUserDeletion = true" class="mt-4 px-6 py-2 bg-red-600 text-white rounded-full font-semibold hover:bg-red-700 transition shadow-sm">
                    Delete My Account
                </button>
            </div>
        </div>
    </div>

    <div x-show="confirmingUserDeletion" x-cloak class="fixed inset-0 z-50 ...">
        </div>
</x-layouts.app-dashboards>