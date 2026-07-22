@extends('layout')

@section("content")

    <section class="auth-section">

        <div class="form-container">

            <h1>Acessar</h1>
            <form action="{{ route("login.auth") }}" method="post">
                @csrf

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

                <button class="scale-button">Acessar</button>

            </form>
        </div>
    </section>

@endsection
