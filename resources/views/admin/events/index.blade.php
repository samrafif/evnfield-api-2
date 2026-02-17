@extends('admin.layouts.app')

@section('title', 'Events - Evnfield Admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Events</h1>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create Event
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Organizer</th>
                <th>Venue</th>
                <th>Start Time</th>
                <th>Status</th>
                <th>Capacity</th>
                <th>Attendees</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr>
                <td>{{ $event->id }}</td>
                <td>{{ $event->title }}</td>
                <td>{{ $event->organizer->name }}</td>
                <td>{{ $event->venue->name }}</td>
                <td>{{ $event->start_time->format('Y-m-d H:i') }}</td>
                <td>
                    <span class="badge bg-{{ $event->status === 'active' ? 'success' : ($event->status === 'cancelled' ? 'danger' : 'secondary') }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </td>
                <td>{{ $event->capacity }}</td>
                <td>{{ $event->current_attendees }}</td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="{{ route('admin.events.attendees', $event) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-people"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this event?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No events found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $events->links() }}
</div>
@endsection
