@extends('layouts.app')
@section('title', 'Find your bodim')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 text-center py-4">
        <h1 class="mb-2">Find your bodim near your campus</h1>
        <p class="text-muted mb-4">Select where you go, see verified bodim sorted by distance.</p>

        <form action="{{ route('search') }}" method="GET" class="row g-2 justify-content-center">
            <div class="col-md-6">
                <select name="place" class="form-select form-select-lg" required>
                    <option value="">📍 Select campus or workplace</option>
                    @foreach($places as $place)
                        <option value="{{ $place->id }}">{{ $place->name }} — {{ $place->town }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary btn-lg w-100" type="submit">Search</button>
            </div>
        </form>
    </div>
</div>
@endsection