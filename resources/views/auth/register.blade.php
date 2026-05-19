<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf
        <div class="rounded-2xl border border-[#CCD0CF]/15 bg-white/[0.04] p-4 text-sm leading-6 text-slate-400">
            Public registration is only for teacher workspace access. Student accounts are created by teachers or admins with generated credentials.
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-400">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-input-glass" placeholder="John Doe">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-400">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-input-glass" placeholder="john@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-400">Password</label>
            <input id="password" type="password" name="password" required class="form-input-glass" placeholder="********">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-400">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-input-glass" placeholder="********">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full">Create Teacher Account</button>

        <p class="text-center text-sm text-gray-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-bold text-purple-300 hover:text-white">Sign In</a>
        </p>
    </form>
</x-guest-layout>
