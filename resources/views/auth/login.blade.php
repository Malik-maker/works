<x-guest-layout>
  <style>
    body {
      background: linear-gradient(135deg, #0b3d91, #1e90ff);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 420px;
      padding: 2.5rem;
      animation: fadeIn 0.6s ease-in-out;
    }

    .login-title {
      text-align: center;
      font-size: 1.8rem;
      font-weight: 600;
      color: #0b3d91;
      margin-bottom: 1.5rem;
    }

    label {
      font-weight: 500;
      color: #333;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 0.8rem 1rem;
      margin-top: 0.3rem;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    input:focus {
      border-color: #1e90ff;
      box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.2);
      outline: none;
    }

    .form-check-label {
      font-size: 0.9rem;
      color: #555;
    }

    .forgot-link {
      font-size: 0.9rem;
      color: #1e90ff;
      text-decoration: none;
    }

    .forgot-link:hover {
      text-decoration: underline;
    }

    .btn-login {
      background: #0b3d91;
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 0.8rem;
      width: 100%;
      font-weight: 500;
      transition: background 0.3s ease;
      margin-top: 1rem;
    }

    .btn-login:hover {
      background: #1e90ff;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>

  <div class="login-card">
    <h2 class="login-title">Admin Login</h2>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <!-- Email Address -->
      <div class="mb-3">
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" class="block mt-1 w-full"
          type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <!-- Password -->
      <div class="mb-3">
        <x-input-label for="password" :value="__('Password')" />
        <x-text-input id="password" class="block mt-1 w-full"
          type="password" name="password" required autocomplete="current-password" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
      </div>

      <!-- Remember Me -->
      <div class="d-flex justify-content-between align-items-center mt-3">
        <label for="remember_me" class="form-check-label">
          <input id="remember_me" type="checkbox" name="remember"> Remember me
        </label>

        @if (Route::has('password.request'))
          <a class="forgot-link" href="{{ route('password.request') }}">
            Forgot your password?
          </a>
        @endif
      </div>

      <button type="submit" class="btn-login">Log in</button>
    </form>
  </div>
</x-guest-layout>
