@extends('admin.layouts.app')

@section('title', 'Create Event - Evnfield Admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Create Event</h1>
    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Back to Events</a>
</div>

<form method="POST" action="{{ route('admin.events.store') }}">
    @csrf
    
    <div class="row">
        <div class="col-md-6">
            <h4>Event Details</h4>
            
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="organizer_id" class="form-label">Organizer</label>
                <select class="form-select @error('organizer_id') is-invalid @enderror" id="organizer_id" name="organizer_id" required>
                    <option value="">Select Organizer</option>
                    @foreach($organizers as $organizer)
                        <option value="{{ $organizer->id }}" {{ old('organizer_id') == $organizer->id ? 'selected' : '' }}>
                            {{ $organizer->name }} ({{ $organizer->email }})
                        </option>
                    @endforeach
                </select>
                @error('organizer_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" value="{{ old('capacity') }}" min="1" required>
                @error('capacity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="start_time" class="form-label">Start Time</label>
                <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                @error('start_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="end_time" class="form-label">End Time</label>
                <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                @error('end_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image_url" class="form-label">Image URL</label>
                <input type="url" class="form-control @error('image_url') is-invalid @enderror" id="image_url" name="image_url" value="{{ old('image_url') }}">
                @error('image_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <h4>Venue Information</h4>
            
            <div class="mb-3">
                <label for="venue_name" class="form-label">Venue Name</label>
                <input type="text" class="form-control @error('venue_name') is-invalid @enderror" id="venue_name" name="venue_name" value="{{ old('venue_name') }}" required>
                @error('venue_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="venue_address" class="form-label">Address</label>
                <input type="text" class="form-control @error('venue_address') is-invalid @enderror" id="venue_address" name="venue_address" value="{{ old('venue_address') }}" required>
                @error('venue_address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="venue_city" class="form-label">City</label>
                <input type="text" class="form-control @error('venue_city') is-invalid @enderror" id="venue_city" name="venue_city" value="{{ old('venue_city') }}" required>
                @error('venue_city')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="venue_state" class="form-label">State/Province</label>
                <input type="text" class="form-control @error('venue_state') is-invalid @enderror" id="venue_state" name="venue_state" value="{{ old('venue_state') }}">
                @error('venue_state')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="venue_country" class="form-label">Country</label>
                <input type="text" class="form-control @error('venue_country') is-invalid @enderror" id="venue_country" name="venue_country" value="{{ old('venue_country') }}" required>
                @error('venue_country')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="venue_postal_code" class="form-label">Postal Code</label>
                <input type="text" class="form-control @error('venue_postal_code') is-invalid @enderror" id="venue_postal_code" name="venue_postal_code" value="{{ old('venue_postal_code') }}">
                @error('venue_postal_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Create Event</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
