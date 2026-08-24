@extends('layouts.app')

@section('title', 'Descubre El Salvador - Guía Turística')

@section('content')
    <header>
        <div class="header-content">
            <h1>Descubre El Salvador</h1>
            <p class="subtitle">Explora los mejores destinos turísticos</p>
        </div>
    </header>

    <main>
        <section class="filters-section">
            <div class="container">
                <h2>Filtrar por Categoría</h2>
                <form method="GET" action="{{ route('destinations.index') }}">
                    <div class="filters-grid">
                        <div class="filter-group">
                            <label for="filter-categoria">Categoría</label>
                            <select id="filter-categoria" name="category">
                                <option value="">Todas las categorías</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ ($params['category'] ?? '') === $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Filtrar</button>
                    <a href="{{ route('destinations.index') }}" class="btn-secondary">Limpiar</a>
                </form>
            </div>
        </section>

        <section class="destinations-section">
            <div class="container">
                <div class="results-header">
                    <h2>Destinos Disponibles</h2>
                    <span id="results-count">{{ count($destinations) }} destino{{ count($destinations) !== 1 ? 's' : '' }} encontrado{{ count($destinations) !== 1 ? 's' : '' }}</span>
                </div>

                <div class="destinations-grid">
                    @forelse($destinations as $dest)
                        <article class="destination-card">
                            <div class="card-image">
                                <img src="{{ asset($dest['image']) }}" alt="{{ $dest['title'] }}" onerror="this.onerror=null; this.src='{{ asset('images/placeholder.svg') }}'">
                                <span class="card-category">{{ $dest['category'] }}</span>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">{{ $dest['title'] }}</h3>
                                <p class="card-department">{{ $dest['department'] }}</p>
                                <p class="card-description">{{ $dest['shortDescription'] }}</p>
                                <div class="card-footer">
                                    <span class="card-price">{{ $dest['price'] === 0 ? 'Gratis' : '$' . $dest['price'] }}</span>
                                    <a href="{{ route('destinations.show', $dest['id']) }}" class="btn-primary">Ver Detalles</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="no-results">
                            <p>No se encontraron destinos con los filtros seleccionados.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
