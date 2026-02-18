@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Car</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="make" class="form-label">Make</label>
                            <input type="text" 
                                   class="form-control @error('make') is-invalid @enderror" 
                                   id="make" 
                                   name="make" 
                                   value="{{ old('make', $car->make) }}" 
                                   required>
                            @error('make')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="model" class="form-label">Model</label>
                            <input type="text" 
                                   class="form-control @error('model') is-invalid @enderror" 
                                   id="model" 
                                   name="model" 
                                   value="{{ old('model', $car->model) }}" 
                                   required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" 
                                   class="form-control @error('price') is-invalid @enderror" 
                                   id="price" 
                                   name="price" 
                                   step="0.01"
                                   value="{{ old('price', $car->price) }}" 
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="photo_path" class="form-label">Car Photo (optional)</label>
                            @if($car->photo_path)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $car->photo_path) }}" alt="{{ $car->make }} {{ $car->model }}" style="max-width: 200px; height: auto;">
                                </div>
                            @endif
                            <input type="file" 
                                   class="form-control @error('photo_path') is-invalid @enderror" 
                                   id="photo_path" 
                                   name="photo_path"
                                   accept="image/*">
                            @error('photo_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Car</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
