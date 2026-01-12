<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
        <x-authentication-card class="w-full max-w-md shadow-xl rounded-2xl">
            
            <x-slot name="logo">
                <div class="flex justify-center mb-6">
                    <x-authentication-card-logo class="h-12 w-auto" />
                </div>
            </x-slot>

            <h2 class="text-center text-2xl font-bold text-gray-800 mb-2">
                Reset your password
            </h2>

            <p class="text-center text-sm text-gray-500 mb-6">
                Enter your email and new password below
            </p>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email -->
                <div>
                    <x-label for="email" value="Email address" class="text-gray-700" />
                    <x-input
                        id="email"
                        type="email"
                        name="email"
                        class="mt-1 block w-full rounded-lg"
                        :value="old('email', $request->email)"
                        required
                        autofocus
                        autocomplete="username"
                    />
                </div>

                <!-- Password -->
                <div>
                    <x-label for="password" value="New password" class="text-gray-700" />
                    <x-input
                        id="password"
                        type="password"
                        name="password"
                        class="mt-1 block w-full rounded-lg"
                        required
                        autocomplete="new-password"
                    />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-label for="password_confirmation" value="Confirm password" class="text-gray-700" />
                    <x-input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="mt-1 block w-full rounded-lg"
                        required
                        autocomplete="new-password"
                    />
                </div>

                <!-- Submit -->
                <div class="pt-2">
                    <x-button class="w-full justify-center text-lg py-3 rounded-lg">
                        Reset Password
                    </x-button>
                </div>
            </form>

        </x-authentication-card>
    </div>
</x-guest-layout>
