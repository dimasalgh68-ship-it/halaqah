<x-guest-layout>
    <div class="welcome-text">
        <h2>Daftar Akun Baru</h2>
        <p>Lengkapi data untuk membuat akun</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input 
                id="name" 
                class="form-input" 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                required 
                autofocus 
                autocomplete="name"
                placeholder="Masukkan nama lengkap"
            >
            @error('name')
                <div class="error-message">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1C4.13438 1 1 4.13438 1 8C1 11.8656 4.13438 15 8 15C11.8656 15 15 11.8656 15 8C15 4.13438 11.8656 1 8 1ZM8 10.5C7.58594 10.5 7.25 10.1641 7.25 9.75V8C7.25 7.58594 7.58594 7.25 8 7.25C8.41406 7.25 8.75 7.58594 8.75 8V9.75C8.75 10.1641 8.41406 10.5 8 10.5ZM8.75 6H7.25V4.5H8.75V6Z" fill="currentColor"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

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
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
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

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input 
                id="password_confirmation" 
                class="form-input"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                placeholder="Ulangi password"
            >
            @error('password_confirmation')
                <div class="error-message">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1C4.13438 1 1 4.13438 1 8C1 11.8656 4.13438 15 8 15C11.8656 15 15 11.8656 15 8C15 4.13438 11.8656 1 8 1ZM8 10.5C7.58594 10.5 7.25 10.1641 7.25 9.75V8C7.25 7.58594 7.58594 7.25 8 7.25C8.41406 7.25 8.75 7.58594 8.75 8V9.75C8.75 10.1641 8.41406 10.5 8 10.5ZM8.75 6H7.25V4.5H8.75V6Z" fill="currentColor"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Role -->
        <div class="form-group">
            <label for="role" class="form-label">Role</label>
            <select id="role" name="role" class="form-input" style="cursor: pointer;">
                <option value="ustadz">Ustadz</option>
                <option value="admin">Admin</option>
            </select>
            @error('role')
                <div class="error-message">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1C4.13438 1 1 4.13438 1 8C1 11.8656 4.13438 15 8 15C11.8656 15 15 11.8656 15 8C15 4.13438 11.8656 1 8 1ZM8 10.5C7.58594 10.5 7.25 10.1641 7.25 9.75V8C7.25 7.58594 7.58594 7.25 8 7.25C8.41406 7.25 8.75 7.58594 8.75 8V9.75C8.75 10.1641 8.41406 10.5 8 10.5ZM8.75 6H7.25V4.5H8.75V6Z" fill="currentColor"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="submit-btn">
            Daftar
        </button>
    </form>

    <div class="register-link">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
    </div>
</x-guest-layout>

