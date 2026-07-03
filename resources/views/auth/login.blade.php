@extends('layouts.guest')
@section('title', 'Iniciar sesión')

@section('content')
    <h1>Bienvenido de nuevo</h1>
    <p class="auth-sub">Ingresa a tu cuenta para continuar</p>

    <form method="POST" action="{{ route('login') }}" class="form-grid">
        @csrf
        <div class="field">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="tu@correo.com">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <label class="checkbox-row">
            <input type="checkbox" name="remember"> Recordarme
        </label>

        <button type="submit" class="btn btn-primary btn-block">Iniciar sesión</button>
    </form>

    <p class="auth-alt">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate gratis</a></p>
@endsection
