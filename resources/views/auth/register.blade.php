@extends('layouts.guest')
@section('title', 'Crear cuenta')

@section('content')
    <h1>Crea tu cuenta</h1>
    <p class="auth-sub">Empieza a controlar tus finanzas hoy</p>

    <form method="POST" action="{{ route('register') }}" class="form-grid">
        @csrf
        <div class="field">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Tu nombre">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="tu@correo.com">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required placeholder="Mínimo 6 caracteres">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repite tu contraseña">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Crear cuenta</button>
    </form>

    <p class="auth-alt">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
@endsection
