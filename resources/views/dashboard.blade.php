@extends('layout')

@section("content")

    <section class="dashboard-section">

        <a href="{{route("animal.create")}}" class="btn-create scale-button">Criar animal</a>

        <header>
            <h1>Animais</h1>

            <form class="animals-filter" method="get">
                @csrf

                <div>
                    <label for="search">Nome e/ou Nome científico</label>
                    <input type="text" value="{{request("search")}}" name="search">
                </div>

                <div>
                    <label for="category_id">Categoria</label>
                    <select name="category_id" id="">
                        <option value="">Todos</option>
                        @foreach($categories as $category)
                            @if(request("category_id") == $category->id)
                                <option value="{{ $category->id  }}" selected>{{$category->name}}</option>
                            @else
                                <option value="{{ $category->id  }}">{{$category->name}}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="risk_id">Risco de extinção</label>
                    <select name="risk_id" id="">
                        <option value="">Todos</option>
                        @foreach($risks as $risk)
                            @if(request("risk_id") == $risk->id)
                                <option value="{{ $risk->id  }}" selected>{{$risk->name}}</option>
                            @else
                                <option value="{{ $risk->id  }}">{{$risk->name}}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status_id">Status de operação</label>
                    <select name="status_id" id="">
                        <option value="">Todos</option>
                        @foreach($status as $stat)
                            @if(request("status_id") == $stat->id)
                                <option value="{{ $stat->id  }}" selected>{{$stat->name}}</option>
                            @else
                                <option value="{{ $stat->id  }}">{{$stat->name}}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <button class="scale-button">Filtrar</button>
                    <a href="{{route("dashboard")}}" class="scale-button">Limpar</a>
                </div>

            </form>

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
                            <a href="{{route("animal.edit", $animal->id)}}"
                               style="background-color: var(--orange-color)" class="scale-button">Editar</a>

                            <button style="background-color: var(--green-color)" class="scale-button"
                                    onclick="viewAnimal({{$animal->id}})">Visualizar
                            </button>

                            <form action="{{ route('animals.delete', $animal->id) }}"
                                  method="POST" class="scale-button"
                                  onsubmit="return confirm('Deseja mesmo deletar {{ $animal->name }}?');">
                                @method('DELETE')
                                @csrf
                                <button type="submit" style="background-color: red">Excluir</button>
                            </form>
                        </td>


                        <dialog id="modal-{{$animal->id}}" class="animal-modal">
                            <header>
                                <h2>{{$animal->name}}</h2>
                                <button type="button" onclick="document.getElementById('modal-{{$animal->id}}').close(); location.reload();">
                                    &#10005;
                                </button>
                            </header>

                            <ul>
                                <li><strong>Nome:</strong> {{$animal->scientific_name}}</li>
                                <li><strong>Nome científico:</strong> {{$animal->description}}</li>
                                <li><strong>Tamanho:</strong> {{$animal->size}}</li>
                                <li><strong>Peso:</strong> {{$animal->weight}}</li>
                                <li><strong>Classificação alimentar:</strong> {{$animal->feed_name}}</li>
                                <li><strong>Risco de extinção:</strong> {{$animal->risk_name}}</li>
                                <li><strong>Categoria do Animal:</strong> {{$animal->category_name}}</li>
                                <li><strong>Status atual de operação:</strong> {{$animal->status_name}}</li>
                            </ul>

                            <div class="pictures-container">
                                @forelse($animal->pictures as $picture)
                                    <img src="{{ asset('storage/'. $picture)}}" alt="">
                                @empty
                                    <p>Nenhuma imagem cadastrada para este animal.</p>
                                @endforelse
                            </div>

                        </dialog>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <script>
        async function viewAnimal(modalId) {
            const modal = document.getElementById(`modal-${modalId}`);
            if (modal) modal.showModal();

            try {
                await fetch(`/animals/${modalId}/visit`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
            } catch (error) {
                console.error('Erro ao contabilizar visita:', error);
            }
        }
    </script>

@endsection
