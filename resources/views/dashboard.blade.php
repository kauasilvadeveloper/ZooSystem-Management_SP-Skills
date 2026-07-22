@extends('layout')

@section("content")

    <section class="dashboard-section">

        <header>
            <h1>Animais</h1>

        </header>

        <div class="table-container">

            <table>
                <thead>
                <th>Nome</th>
                <th>Nome científico</th>
                <th>Quantidade de visitas</th>
                <th>Categoria</th>
                <th>Status de operação</th>
                <th>Risco de extinção</th>
                <th>Ações</th>
                </thead>

                <tbody>
                @foreach($animals as $animal)
                    <tr>
                        <td>{{$animal->name}}</td>
                        <td>{{$animal->scientific_name}}</td>
                        <td>{{$animal->visits}}</td>
                        <td>{{$animal->category_name}}</td>
                        <td>{{$animal->status_name}}</td>

                        @php
                            $color = null;
                            if ($animal->extinction_risk_id == 1){ $color = "#5daf56";}
                            elseif ($animal->extinction_risk_id == 2){ $color = "#dfc644";}
                            elseif ($animal->extinction_risk_id == 3){ $color = "#bf6c39";}
                            elseif ($animal->extinction_risk_id == 4){ $color = "#af2e2e";}
                        @endphp
                        <td style="background-color: {{$color}}; color: var(--white-color); font-weight: bold">{{$animal->risk_name}}</td>
                        <td class="actions-container">
                            <a href="" style="background-color: var(--orange-color)">Editar</a>
                            <button style="background-color: var(--green-color)">Visualizar</button>
                            <form action="" method="post">
                                @method('DELETE')
                                @csrf
                                <button style="background-color: red">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>


    </section>

@endsection
