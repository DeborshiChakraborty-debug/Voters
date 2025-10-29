<div class="p-8">
    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-800 rounded-lg">
        <h2 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">Email Verification Required</h2>
        <p class="text-sm text-blue-800 dark:text-blue-200">
            {{ __('Thank you for registering! You selected enhanced security with 2FA email verification. Before you can access your account, please verify your email address by clicking the verification link we sent to your email.') }}
        </p>
    </div>

    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400 space-y-2">
        <p>📧 <strong>Check your inbox:</strong> Look for an email from Voter's Club</p>
        <p>🔗 <strong>Click the verification link:</strong> This will confirm your email address</p>
        <p>✅ <strong>Then you're all set:</strong> Access your account immediately</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 p-3 font-medium text-sm text-green-700 dark:text-green-200 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-800 rounded">
            ✓ {{ __('A verification link has been sent to the email address you provided.') }}
        </div>
    @endif

    @if(config('app.env') === 'local')
        <div class="mb-4 p-3 text-sm bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="font-semibold text-yellow-900 dark:text-yellow-100 mb-2">📝 Development Mode: Check Logs</p>
            <p class="text-yellow-800 dark:text-yellow-200 text-xs">
                In development, verification emails are logged to your storage/logs/laravel.log file. 
                Check the logs to find the verification link, or use the "Resend Verification Email" button below.
            </p>
        </div>
    @endif

    <div class="mt-6 space-y-4">
        <p class="text-sm text-gray-600 dark:text-gray-400"><strong>Didn't receive the email?</strong></p>
        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-bold hover:shadow-lg transform hover:scale-105 transition-all">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full px-4 py-3 text-sm text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 border border-gray-300 dark:border-gray-600 font-medium transition-colors">
                {{ __('Change Email / Start Over') }}
            </button>
        </form>
    </div>
</div>
