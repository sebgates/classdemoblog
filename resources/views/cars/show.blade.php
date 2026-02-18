@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                @if($car->photo_path)
                    <img src="{{ asset('storage/' . $car->photo_path) }}" 
                         class="card-img-top" 
                         alt="{{ $car->make }} {{ $car->model }}"
                         style="max-height: 400px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h2 class="card-title">{{ $car->make }} {{ $car->model }}</h2>
                    <p class="text-muted">Added by <strong>{{ $car->user->name }}</strong> on {{ $car->created_at->format('M d, Y') }}</p>
                    
                    <div class="my-4">
                        <h5>Price</h5>
                        <p class="h4 text-primary">€{{ number_format($car->price, 2) }}</p>
                    </div>

                    @can('update', $car)
                        <div class="d-flex gap-2">
                            <a href="{{ route('cars.edit', $car) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('cars.destroy', $car) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this car?')">Delete</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('cars.index') }}" class="btn btn-secondary">Back to Cars</a>
            </div>
        </div>
    </div>
</div>
@endsection
