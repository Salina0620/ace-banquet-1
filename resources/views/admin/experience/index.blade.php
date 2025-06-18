@extends('admin.layouts.main')

@section('content')

<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Experience Sections</h2>
        <p><span id="current-date"></span></p>
        <script>
            document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        </script>
    </div>
    <div>
        <h2 id="current-time"></h2>
        <script>
            document.getElementById('current-time').textContent = new Date().toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
        </script>
    </div>
</div>

<div class="container mt-4">
    <div class="card border shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Experience Sections</h2>
            <a href="{{ route('admin.experience.create') }}" class="btn btn-secondary">
                <i class="bi bi-plus-circle"></i> Add New Experience
            </a>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Heading</th>
                    <th>Experience Years</th>
                    <th>Events Hosted</th>
                    <th>Event Space</th>
                    <th>Guest Capacity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($experiences as $experience)
                <tr>
                    <td><img src="{{ asset('storage/' . $experience->image) }}" width="100" alt="Experience Image" /></td>
                    <td>{{ $experience->heading }}</td>
                    <td>{{ $experience->experience_years }}</td>
                    <td>{{ $experience->events_hosted }}</td>
                    <td>{{ $experience->event_space }}</td>
                    <td>{{ $experience->guest_capacity }}</td>
                    <td>
                        <a href="{{ route('admin.experience.edit', $experience->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('admin.experience.destroy', $experience->id) }}">
                            Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">Are you sure you want to delete this experience section?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    var deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var url = button.getAttribute('data-url');
        document.getElementById('deleteForm').action = url;
    });
</script>

@endsection
