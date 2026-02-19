@extends('layout.main')

@section('title','Editando '. $event->title)

@section('content')

<div id="create-event" class="col-md-6 offset-md-3">
    <h1>Editando: {{ $event->title }}</h1>
<!-- Formulário de criação de evento -->
    <form action="/events/update/{{ $event->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="image">Imagem do evento:</label>
            <input type="file" class="form-control" id="image" name="image">
            <img src="/img/events/{{$event->image}}" alt="{{$event->title}}" class="img-preview">
        </div>

        <div class="form-group">
            <label for="title">Evento:</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Nome do evento" value="{{ $event->title }}">
        </div>

        <div class="form-group">
            <label for="date">Data do evento:</label>
            <input type="datetime-local" class="form-control" id="date" name="date" value="{{ $event->date->format('Y-m-d H:i') }}">
        </div>

        <div class="form-group">
            <label for="city">Cidade:</label>
            <input type="text" class="form-control" id="city" name="city" placeholder="Cidade do evento" value="{{ $event->city }}">
        </div>

        <div class="form-group">
            <label for="private">O evento é privado?</label>
            <select name="private" id="private" class="form-control">
                <option value="0">Não</option>
                <option value="1" {{ $event->private == 1 ? "selected='selected'" : "" }}>Sim</option>
            </select> 
        </div>

        <div class="form-group">
            <label for="description">Descrição:</label>
            <textarea class="form-control" id="description" name="description" placeholder="O que vai acontecer no evento?">{{ $event->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Adicione itens de infraestrutura:</label>
            <div class="form-check">
                <input type="checkbox" name="itens[]" value="Cadeiras"> Cadeiras
            </div>
            <div class="form-check">
                <input type="checkbox" name="itens[]" value="Palco"> Palco
            </div>
            <div class="form-check">
                <input type="checkbox" name="itens[]" value="Refrigerantes grátis"> Refrigerantes grátis
            </div>
            <div class="form-check">
                <input type="checkbox" name="itens[]" value="Open food"> Open food
            </div>
            <div class="form-check">
                <input type="checkbox" name="itens[]" value="Brindes"> Brindes
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Editar</button>
    </form>
</div>

@endsection
