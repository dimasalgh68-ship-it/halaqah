<x-guest-layout>
    <div class="welcome-text">
        <h2>Selamat Datang</h2>
        <p>Silakan masuk ke akun Anda</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="success-message">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input 
                id="email" 
                class="form-input" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus 
                autocomplete="username"
                placeholder="nama@example.com"
            >
            @error('email')
                <div class="error-message">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1C4.13438 1 1 4.13438 1 8C1 11.8656 4.13438 15 8 15C11.8656 15 15 11.8656 15 8C15 4.13438 11.8656 1 8 1ZM8 10.5C7.58594 10.5 7.25 10.1641 7.25 9.75V8C7.25 7.58594 7.58594 7.25 8 7.25C8.41406 7.25 8.75 7.58594 8.75 8V9.75C8.75 10.1641 8.41406 10.5 8 10.5ZM8.75 6H7.25V4.5H8.75V6Z" fill="currentColor"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input 
                id="password" 
                class="form-input"
                type="password"
                name="password"
                required 
                autocomplete="current-password"
                placeholder="••••••••"
            >
            @error('password')
                <div class="error-message">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1C4.13438 1 1 4.13438 1 8C1 11.8656 4.13438 15 8 15C11.8656 15 15 11.8656 15 8C15 4.13438 11.8656 1 8 1ZM8 10.5C7.58594 10.5 7.25 10.1641 7.25 9.75V8C7.25 7.58594 7.58594 7.25 8 7.25C8.41406 7.25 8.75 7.58594 8.75 8V9.75C8.75 10.1641 8.41406 10.5 8 10.5ZM8.75 6H7.25V4.5H8.75V6Z" fill="currentColor"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
            <label class="checkbox-container" style="margin: 0;">
                <input id="remember_me" type="checkbox" class="checkbox-input" name="remember">
                <span class="checkbox-label">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="forgot-password" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="submit-btn">
            Masuk
        </button>
    </form>

    @if (Route::has('register'))
        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    @endif
</x-guest-layout>

