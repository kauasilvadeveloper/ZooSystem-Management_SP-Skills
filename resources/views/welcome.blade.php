@extends('layout')

@section("content")

    <section class="landing-section">

        <h1>Bem vindo(a) ao ZooSystem Management</h1>

        <div>
            <a href="{{ route("login") }}">Acessar</a>
            <a href="{{ route("register") }}">Cadastrar</a>
        </div>
    </section>
@endsection
