@extends('layouts.app')

@section('title', $destination['title'] . ' - Guía Turística de El Salvador')

@section('content')
    <header>
        <div class="header-content">
            <h1>Detalle del Destino</h1>
            <a href="{{ route('destinations.index') }}" class="btn-back">&larr; Volver a la lista</a>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="destination-detail">
                <div class="detail-header">
                    <div class="detail-image">
                        <img src="{{ asset($destination['image']) }}" alt="{{ $destination['title'] }}" onerror="this.onerror=null; this.src='{{ asset('images/placeholder.svg') }}'">
                    </div>
                    <div class="detail-info">
                        <span class="detail-category">{{ $destination['category'] }}</span>
                        <h1 class="detail-title">{{ $destination['title'] }}</h1>
                        <p class="detail-department">{{ $destination['department'] }}</p>
                        <p class="detail-price"><strong>Precio:</strong> {{ $destination['price'] === 0 ? 'Gratis' : '$' . $destination['price'] }}</p>
                    </div>
                </div>

                <div class="detail-content">
                    <div class="detail-section">
                        <h2>Descripción</h2>
                        <p>{{ $destination['description'] }}</p>
                    </div>

                    <div class="detail-section">
                        <h2>Aspectos Destacados</h2>
                        <ul class="highlights-list">
                            @foreach($destination['highlights'] as $highlight)
                                <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-section">
                            <h3>Horario</h3>
                            <p>{{ $destination['schedule'] }}</p>
                        </div>

                        <div class="detail-section">
                            <h3>Duración</h3>
                            <p>{{ $destination['duration'] }}</p>
                        </div>

                        <div class="detail-section">
                            <h3>Ubicación</h3>
                            <p>{{ $destination['location'] }}</p>
                        </div>

                        <div class="detail-section">
                            <h3>Contacto</h3>
                            <p><strong>Email:</strong> {{ $destination['contact'] }}</p>
                            <p><strong>Teléfono:</strong> {{ $destination['phone'] }}</p>
                        </div>
                    </div>

                    <div class="detail-section contact-form-section">
                        <h2>Solicitar Más Información</h2>

                        @if(session('success'))
                            <div id="form-success" class="form-success">
                                <h3>¡Solicitud Enviada!</h3>
                                <p>Gracias por tu interés en {{ $destination['title'] }}. Nos pondremos en contacto contigo pronto.</p>
                                <a href="{{ route('destinations.index') }}" class="btn-primary" style="margin-top: 1rem; display: inline-block;">Volver a la lista</a>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    document.getElementById('form-success').scrollIntoView({ behavior: 'smooth', block: 'center' });
                                });
                            </script>
                        @else
                            <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                                @csrf
                                <input type="hidden" name="destination_id" value="{{ $destination['id'] }}">

                                <div class="form-group">
                                    <label for="form-name">Nombre Completo *</label>
                                    <input type="text" id="form-name" name="name" required value="{{ old('name') }}">
                                    @error('name')
                                        <p style="color: red; font-size: 0.85rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="form-email">Correo Electrónico *</label>
                                    <input type="email" id="form-email" name="email" required value="{{ old('email') }}">
                                    @error('email')
                                        <p style="color: red; font-size: 0.85rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="form-phone">Teléfono</label>
                                    <input type="tel" id="form-phone" name="phone" value="{{ old('phone') }}">
                                </div>

                                <div class="form-group">
                                    <label for="form-date">Fecha de Visita Planeada</label>
                                    <input type="date" id="form-date" name="date" value="{{ old('date') }}">
                                </div>

                                <div class="form-group">
                                    <label for="form-people">Número de Personas</label>
                                    <input type="number" id="form-people" name="people" min="1" max="50" value="{{ old('people') }}">
                                </div>

                                <div class="form-group">
                                    <label for="form-message">Mensaje o Consulta Adicional</label>
                                    <textarea id="form-message" name="message" rows="4">{{ old('message') }}</textarea>
                                </div>

                                <button type="submit" class="btn-primary">Enviar Solicitud</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
