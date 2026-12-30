@extends('layouts.app')
@section('title', 'Edit Listing')

@section('content')
<h2>Edit: {{ $listing->title }}</h2>
<form action="{{ route('owner.listings.update', $listing) }}" method="POST" enctype="multipart/form-data" class="row g-3">
    @csrf @method('PUT')
    <div class="col-md-8">
        <label class="form-label">Title</label>
        <input name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $listing->title) }}" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Room type</label>
        <select name="room_type" class="form-select" required>
            @foreach(['single','shared','annex','house'] as $rt)
                <option value="{{ $rt }}" {{ old('room_type', $listing->room_type) == $rt ? 'selected' : '' }}>{{ ucfirst($rt) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $listing->description) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Monthly rent (Rs)</label>
        <input name="rent" type="number" class="form-control" value="{{ old('rent', $listing->rent) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Key money (Rs)</label>
        <input name="key_money" type="number" class="form-control" value="{{ old('key_money', $listing->key_money) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Free places</label>
        <input name="free_places" type="number" class="form-control" value="{{ old('free_places', $listing->free_places) }}" min="0" max="20" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Gender allowed</label>
        <select name="gender" class="form-select" required>
            @foreach(['any','male','female'] as $g)
                <option value="{{ $g }}" {{ old('gender', $listing->gender) == $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Facilities</label><br>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="meals" value="1" id="meals"
                {{ old('meals', $listing->facilities['meals'] ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="meals">Meals</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="wifi" value="1" id="wifi"
                {{ old('wifi', $listing->facilities['wifi'] ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="wifi">Wi-Fi</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="bathroom" value="1" id="bathroom"
                {{ old('bathroom', $listing->facilities['bathroom'] ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="bathroom">Attached bathroom</label>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Latitude</label>
        <input name="latitude" id="latitude" class="form-control" value="{{ old('latitude', $listing->latitude) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Longitude</label>
        <input name="longitude" id="longitude" class="form-control" value="{{ old('longitude', $listing->longitude) }}" required>
    </div>
    <div class="col-12">
        <label class="form-label">Pick location on map (click)</label>
        <div id="map" style="height: 320px;" class="border rounded"></div>
    </div>
    <div class="col-12">
        <label class="form-label">Add more photos (JPG/PNG, ≤2MB each)</label>
        <input type="file" name="photos[]" class="form-control" accept="image/jpeg,image/png" multiple>
        <small class="text-muted">Currently {{ $listing->photos->count() }} photos</small>
    </div>
    <div class="col-12">
        <label class="form-label">Rules (optional)</label>
        <textarea name="rules" class="form-control" rows="2">{{ old('rules', $listing->rules) }}</textarea>
    </div>
    <div class="col-12">
        <button class="btn btn-primary">Update (pending approval)</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const lat = {{ $listing->latitude }};
    const lng = {{ $listing->longitude }};
    const map = L.map('map').setView([lat, lng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    let marker = L.marker([lat, lng]).addTo(map);
    map.on('click', (e) => {
        marker.setLatLng(e.latlng);
        document.getElementById('latitude').value = e.latlng.lat.toFixed(7);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(7);
    });
</script>
@endpush