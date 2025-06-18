@extends('admin.layouts.main')

@section('content')

<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Room List</h2>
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
            <h2>
                Rooms
                @if(request('type'))
                    - {{ request('type') }}
                @endif
            </h2>
            <a href="{{ route('admin.rooms.create') }}" class="btn btn-secondary bg-secondary">
                <i class="bi bi-plus-circle "></i> Add New Room
            </a>
        </div>

        {{-- Filter Buttons --}}
        <div class="mb-3">
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary {{ request('type') ? '' : 'active' }}">
                All
            </a>
            <a href="{{ route('admin.rooms.index', ['type' => 'VIP Room']) }}" class="btn btn-outline-secondary {{ request('type') == 'VIP Room' ? 'active' : '' }}">
                VIP
            </a>
            <a href="{{ route('admin.rooms.index', ['type' => 'Terraces']) }}" class="btn btn-outline-secondary {{ request('type') == 'Terraces' ? 'active' : '' }}">
                Terrace
            </a>
            <a href="{{ route('admin.rooms.index', ['type' => 'Ballroom']) }}" class="btn btn-outline-secondary {{ request('type') == 'Ballroom' ? 'active' : '' }}">
                Ballroom
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

       <table class="table table-bordered">
    <thead>
        <tr>
            <th>Type</th>
            <th>Title</th>
            <th>Image</th>
            <th>Dimension</th>
            <th>Total Area</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rooms as $room)
            <tr>
                <td>{{ $room->type }}</td>
                <td>{{ $room->title }}</td>
                <td><img src="{{ asset('storage/' . $room->image) }}" width="100" alt="Room Image"></td>
                <td>{{ str_replace(' * ', ' X ', $room->dimension) }}</td>
                <td>{{ $room->total_area }}</td>
                <td>
                    <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteModal"
                        data-url="{{ route('admin.rooms.destroy', $room->id) }}">
                        Delete
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No rooms found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
    {{ $rooms->links('pagination::bootstrap-5') }}
</div>

    </div>
</div>


<!-- Reusable Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this room?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Script to handle dynamic form action -->
<script>
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-url');
        const form = deleteModal.querySelector('#deleteForm');
        form.action = url;
    });
</script>

@endsection

