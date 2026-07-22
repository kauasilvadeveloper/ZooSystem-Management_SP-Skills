@extends('layout')

@section("content")

    <section class="auth-section">

        <div class="form-container">

            <h1>Cadastro</h1>
            <form action="{{ route("register.auth") }}" method="post">
                @csrf

                <div class="input-container">
                    <label for="name">Nome</label>
                    <input type="text" name="name" value="{{ old("name") }}" placeholder="Digite seu nome">
                    @error('name')
                    <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-container">
                    <label for="email">E-mail</label>
                    <input type="text" name="email" value="{{ old("email") }}" placeholder="Digite seu e-mail">
                    @error('email')
                    <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-container">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="Digite sua senha">
                    @error('password')
                    <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-container">
                    <label for="password_confirmation">Confirmar senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirme sua senha">
                    @error('password_confirmation')
                    <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mask-input-container">
                    <label for="maskCheckBox">Mostrar senha</label>
                    <input type="checkbox" name="maskCheckBox" id="maskCheckBox" onclick="showPassword()">
                </div>

                <button class="scale-button">Cadastrar</button>

            </form>
        </div>
    </section>

    <script>
        const checkBox = document.getElementById("maskCheckBox")
        const passwordInput = document.getElementById("password")
        const confirmInput = document.getElementById("password_confirmation")

        function showPassword() {
            if (checkBox.checked) {
                checkBox.value = false
                passwordInput.type = "text"
                confirmInput.type = "text"
            } else {
                checkBox.value = true
                passwordInput.type = "password"
                confirmInput.type = "password"
            }
        }
    </script>
@endsection
