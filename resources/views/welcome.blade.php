@extends('layout.main')

@section('title','HDC events')

@section('content')

   <div class="container-fluid p-0">
    <div id="search-container" class="col-md-12">
        @if($search)
            <h2>Buscando por: {{ $search }}</h2>
        @else
        <h1>Busque um evento</h1>
        @endif

        <form action="/" method="GET">
            <input type="text"
                   id="search"
                   name="search"
                   class="form-control w-50 mx-auto"
                   placeholder="Procurar...">
        </form>
        </div>
    </div>


    <div id="events-container" class="col-md-12 mt-4">
      <h2>Próximos eventos</h2>
      <p class="subtitle">Veja os eventos dos próximos dias</p>
      <div id="cards-container" class="row">
        @foreach($events as $event)
          <div class="card col-md-3">
              <img src="/img/events/{{ $event->image }}" alt="{{ $event->title }}">
              <div class="card-body">
                  <p class="card-date">{{ date('d/m/y', strtotime($event->date)) }}</p>
                  <h5 class="card-title">{{ $event->title }}</h5>
                  <p class="card-participants">X Participantes</p>
                  <a href="/events/{{ $event->id }}" class="btn btn-primary">Saber mais</a>
               </div>
            </div>
            @endforeach
            @if(count($events) == 0 && $search)
                <p>Não foi possível encontrar nenhum evento com {{ $search }}!</p>
            @elseif(count($events) == 0)
                <p>Não há eventos disponíveis</p>    
            @endif
        </div>
    </div>
@endsection