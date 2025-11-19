<section class="mb-4">

    <header class="mb-3">
        <h2 class="h5 text-dark">
            {{ __('Update Password') }}
        </h2>

        <p class="text-muted small mt-1">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <!-- Current Password -->
        <div class="mb-3">
            <label for="current_password" class="form-label">{{ __('Current Password') }}</label>
            <input id="current_password"
                   type="password"
                   name="current_password"
                   class="form-control @error('current_password','updatePassword') is-invalid @enderror"
                   autocomplete="current-password">

            @if ($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('current_password') }}
                </div>
            @endif
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('New Password') }}</label>
            <input id="password"
                   type="password"
                   name="password"
                   class="form-control @error('password','updatePassword') is-invalid @enderror"
                   autocomplete="new-password">

            @if ($errors->updatePassword->has('password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password') }}
                </div>
            @endif
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   class="form-control @error('password_confirmation','updatePassword') is-invalid @enderror"
                   autocomplete="new-password">

            @if ($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password_confirmation') }}
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-primary">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <p id="passwordSavedMessage" class="text-success small m-0">
                    {{ __('Saved.') }}
                </p>

                <script>
                    setTimeout(() => {
                        let msg = document.getElementById('passwordSavedMessage');
                        if (msg) msg.style.display = 'none';
                    }, 2000);
                </script>
            @endif
        </div>
    </form>
</section>
