@extends('auth.layout')

@section('title', 'Ingresar')

@section('card')
            <a href="{{ route('pacificode.promo') }}" class="back-link" data-enter><i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al sitio</a>
            <h2 data-enter>Bienvenido a {{ config('business.platform.name') }}</h2>
            <p class="lead-copy" data-enter>Ingresa con tu cuenta para administrar tu negocio.</p>

            @if(session('status'))
                <div class="alert alert-success mb-4" role="status"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i> {{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" id="loginForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Correo o usuario</label>
                    <input type="text" inputmode="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" aria-invalid="false" placeholder="tucorreo@barberia.com o root">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Contraseña</label>
                    <div class="password-field">
                        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password" aria-invalid="false" placeholder="••••••••">
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Mostrar contraseña" aria-controls="password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                </div>
                <p class="mb-3 text-end"><a href="{{ route('password.request') }}" class="forgot-link">¿Olvidaste tu contraseña?</a></p>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">Mantener la sesión iniciada</label>
                </div>
                <button type="submit" class="login-btn">
                    Ingresar <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            {{-- Solo en el equipo local: en producción jamás se muestran credenciales. --}}
@endsection

@push('scripts')
<script>
    (() => {
        const input = document.getElementById('password');
        const toggle = document.getElementById('passwordToggle');
        const supportsUserInvalid = window.CSS?.supports?.('selector(:user-invalid)');
        const syncInvalid = (field) => {
            field.setAttribute('aria-invalid', supportsUserInvalid && field.matches(':user-invalid') ? 'true' : 'false');
        };
        ['email', 'password'].forEach((id) => {
            const field = document.getElementById(id);
            if (!field) return;
            field.setAttribute('aria-invalid', 'false');
            ['blur', 'input', 'invalid'].forEach((event) => field.addEventListener(event, () => syncInvalid(field)));
        });
        toggle?.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
            toggle.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
        document.getElementById('loginForm')?.addEventListener('submit', (event) => {
            if (!event.target.checkValidity()) return;
            const button = event.target.querySelector('[type="submit"]');
            button.disabled = true;
            button.innerHTML = '<span class="spinner" aria-hidden="true"></span> Ingresando…';
        });
    })();
</script>
@endpush
