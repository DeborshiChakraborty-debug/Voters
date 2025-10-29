<div class="p-8">
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('messages.name')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
            <x-text-input id="name" class="block mt-2 w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="{{ __('messages.name') }}" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600 dark:text-red-400 text-sm" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('messages.email')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
            <x-text-input id="email" class="block mt-2 w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="{{ __('messages.email') }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 dark:text-red-400 text-sm" />
        </div>

        <!-- Role Selection -->
        <div class="border-t border-gray-200 dark:border-gray-700 pt-5">
            <x-input-label for="role" :value="__('Account Type')" class="text-sm font-semibold text-gray-700 dark:text-gray-300 block mb-3" />
            <div class="space-y-3">
                <div class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-purple-50 dark:hover:bg-gray-700 transition-colors cursor-pointer" onclick="document.getElementById('role_voter').checked = true">
                    <input id="role_voter" type="radio" name="role" value="voter" {{ old('role') === 'voter' || !old('role') ? 'checked' : '' }} class="w-4 h-4 text-purple-600">
                    <label for="role_voter" class="ml-3 cursor-pointer flex-1">
                        <span class="block font-bold text-gray-900 dark:text-white">👥 Voter</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Participate in elections and cast your vote') }}</span>
                    </label>
                </div>
                <div class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-purple-50 dark:hover:bg-gray-700 transition-colors cursor-pointer" onclick="document.getElementById('role_admin').checked = true">
                    <input id="role_admin" type="radio" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }} class="w-4 h-4 text-purple-600">
                    <label for="role_admin" class="ml-3 cursor-pointer flex-1">
                        <span class="block font-bold text-gray-900 dark:text-white">⚙️ Admin</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Create elections, manage candidates, and view analytics') }}</span>
                    </label>
                </div>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2 text-red-600 dark:text-red-400 text-sm" />
        </div>

        <!-- 2FA Option -->
        <div class="border-t border-gray-200 dark:border-gray-700 pt-5">
            <x-input-label for="enable_2fa" :value="__('Security Option')" class="text-sm font-semibold text-gray-700 dark:text-gray-300 block mb-3" />
            <div class="space-y-3">
                <div class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-green-50 dark:hover:bg-gray-700 transition-colors cursor-pointer" onclick="document.getElementById('two_fa_disabled').checked = true">
                    <input id="two_fa_disabled" type="radio" name="enable_2fa" value="0" {{ old('enable_2fa') === '0' || !old('enable_2fa') ? 'checked' : '' }} class="w-4 h-4 text-purple-600">
                    <label for="two_fa_disabled" class="ml-3 cursor-pointer flex-1">
                        <span class="block font-bold text-gray-900 dark:text-white">✓ Normal Registration</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Standard registration without email verification') }}</span>
                    </label>
                </div>
                <div class="flex items-center p-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors cursor-pointer" onclick="document.getElementById('two_fa_enabled').checked = true">
                    <input id="two_fa_enabled" type="radio" name="enable_2fa" value="1" {{ old('enable_2fa') === '1' ? 'checked' : '' }} class="w-4 h-4 text-purple-600">
                    <label for="two_fa_enabled" class="ml-3 cursor-pointer flex-1">
                        <span class="block font-bold text-gray-900 dark:text-white">🔐 2FA Email Verification</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Enhanced security with email verification required') }}</span>
                    </label>
                </div>
            </div>
            <x-input-error :messages="$errors->get('enable_2fa')" class="mt-2 text-red-600 dark:text-red-400 text-sm" />
        </div>

        <!-- Password -->
        <div class="border-t border-gray-200 dark:border-gray-700 pt-5">
            <x-input-label for="password" :value="__('messages.password')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
            <x-text-input id="password" class="block mt-2 w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="{{ __('messages.password') }}" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 dark:text-red-400 text-sm" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
            <x-text-input id="password_confirmation" class="block mt-2 w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('Confirm Password') }}" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600 dark:text-red-400 text-sm" />
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-between pt-4">
            <a class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium transition-colors" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
            <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-3 rounded-lg font-bold hover:shadow-lg transform hover:scale-105 transition-all">
                {{ __('messages.register') }}
            </button>
        </div>
    </form>
</div>
