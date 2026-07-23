@extends('layout')

@section("content")

    <section class="animal-form-section">
        <h1>
            Editar {{$animal->name}}
        </h1>

        <form action="{{ route("animal.update", $animal->id) }}" method="post" enctype="multipart/form-data">
            @method('PUT')
            @csrf

            <div>
                <label for="description">Descrição</label>
                <input type="text" name="description" value="{{ $animal->description }}">
                @error('description')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="size">Tamanho</label>
                <input type="number" step="0.01" name="size" value="{{ $animal->size }}">
                @error('size')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="weight">Peso</label>
                <input type="number" step="0.01" name="weight" value="{{ $animal->weight  }}">
                @error('weight')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="status_id">Status atual de operação</label>
                <select name="status_id" id="">
                    @foreach($status as $state)
                        @if($state->id == $animal->status_id)
                            <option value="{{$state->id}}" selected>{{$state->name}}</option>
                        @else
                            <option value="{{$state->id}}">{{$state->name}}</option>
                        @endif
                    @endforeach
                </select>
                @error('status_id')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div class="removed-images-wrapper">
                <label>Imagens atuais</label>
                <div class="images-container">
                    @forelse ($pictures as $picture)
                        <div >
                            <img
                                src="{{ asset('storage/' . $picture->filepath) }}"
                                alt="Foto do animal {{ $animal->name ?? '' }}"
                            >
                            <label class="picture-remove-label">
                                <span>Remover</span>
                                <input
                                    type="checkbox"
                                    name="removed_pictures[]"
                                    value="{{ $picture->id }}"
                                >
                            </label>
                        </div>
                    @empty
                        <p>Nenhuma imagem cadastrada para este animal.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <label for="images[]">Imagens</label>
                <input type="file" multiple name="images[]" accept="image/*" id="">
                @error('images' )
                <span style="color: red;">{{ $message }}</span>
                @enderror

                @error('images.*')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <button class="scale-button">Editar</button>
        </form>

    </section>
@endsection
