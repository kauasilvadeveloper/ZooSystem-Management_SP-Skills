@extends('layout')

@section("content")

    <section class="animal-form-section">
        <h1>
            Criar animal
        </h1>

        <form action="{{ route("animal.store") }}" method="post" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="name">Nome</label>
                <input type="text" name="name" value="{{ old("name") }}">
                @error('name')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="scientific_name">Nome científico</label>
                <input type="text" name="scientific_name" value="{{ old("scientific_name") }}">
                @error('scientific_name')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="description">Descrição</label>
                <input type="text" name="description" value="{{ old("description") }}">
                @error('description')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="size">Tamanho</label>
                <input type="number" step="0.01" name="size" value="{{ old("size") }}">
                @error('size')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="weight">Peso</label>
                <input type="number" step="0.01" name="weight" value="{{ old("weight") }}">
                @error('weight')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="feed_class_id">Classificação alimentar</label>
                <select name="feed_class_id" id="">
                    @foreach($feeds as $feed)
                        @if($feed->id == old("feed_class_id"))
                            <option value="{{$feed->id}}" selected>{{$feed->name}}</option>
                        @else
                            <option value="{{$feed->id}}">{{$feed->name}}</option>
                        @endif
                    @endforeach
                </select>
                @error('feed_class_id')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="extinction_risk_id">Risco de extinção</label>
                <select name="extinction_risk_id" id="">
                    @foreach($risks as $risk)
                        @if($risk->id == old("extinction_risk_id"))
                            <option value="{{$risk->id}}" selected>{{$risk->name}}</option>
                        @else
                            <option value="{{$risk->id}}">{{$risk->name}}</option>
                        @endif
                    @endforeach
                </select>
                @error('extinction_risk_id')
                <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="status_id">Status atual de operação</label>
                <select name="status_id" id="">
                    @foreach($status as $state)
                        @if($state->id == old("status_id"))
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

            <div>
                <label for="category_id">Categoria</label>
                <select name="category_id" id="">
                    @foreach($categories as $category)
                        @if($category->id == old("category_id"))
                            <option value="{{$category->id}}" selected>{{$category->name}}</option>
                        @else
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endif
                    @endforeach
                </select>
                @error('category_id')
                <span style="color: red;">{{ $message }}</span>
                @enderror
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

            <button class="scale-button">Criar</button>
        </form>

    </section>
@endsection
