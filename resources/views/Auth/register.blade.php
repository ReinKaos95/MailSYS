@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<div class="card-auth">
    <h1>Crear cuenta</h1>
    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">Únete a MailSYS</p>

    @if ($errors->any())
        <div class="alert-error" style="margin-bottom: 16px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <label for="name">Nombre completo</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>

        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirmation">Confirmar contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button type="submit">Registrarse</button>
    </form>

    <p style="margin-top: 16px; text-align: center; font-size: 13px;">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
    </p>
</div>
@endsection