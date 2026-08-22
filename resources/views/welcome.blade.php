@extends('layout')

@section("content")

    <section class="landing-section">

        <img src="{{ asset("images/welcome_image_2.jpeg") }}" alt="" class="welcome-image">

        <div class="landing-container">
            <h1>Bem vindo(a) ao ZooSystem Management</h1>

            <div>
                <a href="{{ route("login") }}" class="scale-button">Acessar</a>
                <a href="{{ route("register") }}" class="scale-button">Cadastrar</a>
            </div>
        </div>

        <img src="{{ asset("images/welcome_image_3.jpg") }}" alt="" class="welcome-image">
    </section>

@endsection
