@extends('layouts.app')

@section('title', 'Destino no encontrado')

@section('content')
    <header>
        <div class="header-content">
            <h1>Destino no encontrado</h1>
            <a href="{{ route('destinations.index') }}" class="btn-back">&larr; Volver a la lista</a>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="not-found">
                <h2>Destino no encontrado</h2>
                <p>El destino que buscas no existe o ha sido removido.</p>
                <a href="{{ route('destinations.index') }}" class="btn-primary">Volver a la lista</a>
            </div>
        </div>
    </main>
@endsection
