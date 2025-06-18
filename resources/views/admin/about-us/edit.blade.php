@extends('admin.layouts.main')

@section('content')

<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>About Us</h2>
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Edit About Us</h2>
        <a href="{{ route('admin.abouts.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to About Us List
        </a>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>There were some problems with your input.</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.abouts.update', $about->id) }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <select id="title" name="title" class="form-control" required>
                <option value="" disabled {{ old('title', $about->title) ? '' : 'selected' }}>-- Select Title --</option>
                <option value="About Us" {{ old('title', $about->title) == 'About Us' ? 'selected' : '' }}>About Us</option>
                <option value="OUR STORY" {{ old('title', $about->title) == 'OUR STORY' ? 'selected' : '' }}>OUR STORY</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Current Image</label><br>
            <img src="{{ asset('storage/' . $about->image) }}" alt="About Image" width="150" class="mb-2">
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <small class="text-muted">Leave blank to keep current image</small>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="5" class="form-control" required>{{ old('description', $about->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle"></i> Update About Us
        </button>
    </form>
</div>

@endsection

@push('styles')
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <!-- jQuery (required by Summernote) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

    <script>
        // Initialize Summernote
        $(document).ready(function () {
            $('#description').summernote({
                height: 250,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['fontsize']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture']],
                    ['view', ['codeview']]
                ]
            });
        });

        // Optional: Image preview on edit form (if you want to preview newly chosen image)
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(event) {
                let imgPreview = document.querySelector('#imagePreview');
                if (!imgPreview) {
                    imgPreview = document.createElement('img');
                    imgPreview.id = 'imagePreview';
                    imgPreview.style.maxWidth = '100%';
                    imgPreview.classList.add('mb-3');
                    e.target.parentNode.insertBefore(imgPreview, e.target.nextSibling);
                }
                imgPreview.src = event.target.result;
                imgPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush
