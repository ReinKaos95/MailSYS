@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="card-auth">
    <h1>MailSYS</h1>
    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">Inicia sesión para continuar</p>

    @if ($errors->any())
        <div class="alert-error" style="margin-bottom: 16px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Ingresar</button>
    </form>

    <p style="margin-top: 16px; text-align: center; font-size: 13px;">
        ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
    </p>
</div>
@endsection