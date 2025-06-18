@extends('admin.layouts.main')

@section('content')

<div class="container mt-4">
    <div class="card border shadow-sm p-4">
        <h2>Edit Experience Section</h2>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.experience.update', $experience->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                @if ($experience->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $experience->image) }}" alt="Current Image" style="max-height: 150px;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Leave blank to keep the current image.</small>
            </div>

            <div class="mb-3">
                <label for="heading" class="form-label">Heading</label>
                <input type="text" name="heading" class="form-control" value="{{ old('heading', $experience->heading) }}" required>
            </div>

            <div class="mb-3">
                <label for="paragraph1" class="form-label">Paragraph 1 (20-25 words)</label>
                <textarea name="paragraph1" class="form-control" rows="4" required>{{ old('paragraph1', $experience->paragraph1) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="paragraph2" class="form-label">Paragraph 2 (25-30 words)</label>
                <textarea name="paragraph2" class="form-control" rows="4" required>{{ old('paragraph2', $experience->paragraph2) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="experience_years" class="form-label">Experience Years</label>
                    <input type="text" name="experience_years" class="form-control" value="{{ old('experience_years', $experience->experience_years) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="events_hosted" class="form-label">Events Hosted</label>
                    <input type="text" name="events_hosted" class="form-control" value="{{ old('events_hosted', $experience->events_hosted) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="event_space" class="form-label">Event Space</label>
                    <input type="text" name="event_space" class="form-control" value="{{ old('event_space', $experience->event_space) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="guest_capacity" class="form-label">Guest Capacity</label>
                    <input type="text" name="guest_capacity" class="form-control" value="{{ old('guest_capacity', $experience->guest_capacity) }}" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.experience.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>

@endsection
