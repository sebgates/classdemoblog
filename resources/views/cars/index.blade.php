@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Cars Inventory</h2>
                @auth
                    <a href="{{ route('cars.create') }}" class="btn btn-primary">Add New Car</a>
                @endauth
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($cars->count() > 0)
                <div class="row">
                    @foreach($cars as $car)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 bg-light">
                                @if($car->photo_path)
                                    <img src="{{ asset('storage/' . $car->photo_path) }}" 
                                         class="card-img-top" 
                                         alt="{{ $car->make }} {{ $car->model }}"
                                         style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-secondary" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <span class="text-white">No Photo</span>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $car->make }} {{ $car->model }}</h5>
                                    <p class="card-text text-muted">€{{ number_format($car->price, 2) }}</p>
                                    <small class="text-muted">By {{ $car->user->name }}</small>
                                </div>
                                <div class="card-footer bg-white">
                                    <a href="{{ route('cars.show', $car) }}" class="btn btn-sm btn-info">View</a>
                                    @can('update', $car)
                                        <a href="{{ route('cars.edit', $car) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('cars.destroy', $car) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{ $cars->links() }}
            @else
                <div class="alert alert-info">
                    No cars found. @auth<a href="{{ route('cars.create') }}">Add the first car</a>@endauth
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
