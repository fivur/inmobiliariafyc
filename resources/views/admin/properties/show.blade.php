@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <!-- Display the property image -->
            @if($property->image)
                <img src="{{ asset('storage/' . $property->image) }}" alt="{{ $property->title }}" class="img-fluid mb-4">
            @endif

            <!-- Display the property title -->
            <h1>{{ $property->title }}</h1>

            <!-- Property details -->
            <p><strong>Descripción:</strong> {{ $property->description }}</p>
            <p><strong>Ubicación:</strong> {{ $property->location }}</p>
            <p><strong>Tipo de propiedad:</strong> {{ $property->type }}</p>
            <p><strong>Área:</strong> {{ $property->area }} m<sup>2</sup></p>
            <p><strong>Habitaciones:</strong> {{ $property->bedrooms }}</p>
            <p><strong>Baños:</strong> {{ $property->bathrooms }}</p>

            <!-- Display garage information if it exists -->
            @if($property->garage)
                <p><strong>Garaje:</strong> {{ $property->garage }} espacio(s)</p>
            @endif

            <!-- Display price with formatted currency -->
            <p><strong>Precio:</strong> ${{ number_format($property->price, 2) }}</p>

            <!-- Display seller information -->
            <p><strong>Vendedor:</strong> {{ $property->seller->name }}</p>

            <!-- Display publish date in a human-readable format -->
            <p><strong>Publicado:</strong> {{ $property->created_at->diffForHumans() }}</p>
        </div>
    </div>

    <!-- Back to listing button -->
    <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary mt-3">Volver al Listado</a>
</div>
@endsection
