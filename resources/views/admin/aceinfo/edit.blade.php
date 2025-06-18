@extends('admin.layouts.main')

@section('content')
<div class="banner mt-3 bg-light text-dark p-4 d-flex justify-content-between align-items-center border rounded shadow-sm">
    <div>
        <h2 class="mb-1">Edit Contact Info</h2>
        <p class="mb-0"><span id="current-date"></span></p>
    </div>
    <div>
        <h3 class="mb-0" id="current-time"></h3>
    </div>
</div>

<div class="container mt-4">
    <div class="card border shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Edit Info</h2>
            <a href="{{ route('admin.aceinfos.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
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

        <form action="{{ route('admin.aceinfos.update', $aceinfo->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="phone_1" class="form-label">Primary Phone</label>
                <input type="text" name="phone_1" class="form-control" value="{{ $aceinfo->phone_1 }}" required>
            </div>

            <div class="mb-3">
                <label for="phone_2" class="form-label">Secondary Phone (Optional)</label>
                <input type="text" name="phone_2" class="form-control" value="{{ $aceinfo->phone_2 }}">
            </div>

            <div class="mb-3">
                <label for="phone_3" class="form-label">Additional Phone (Optional)</label>
                <input type="text" name="phone_3" class="form-control" value="{{ $aceinfo->phone_3 }}">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $aceinfo->email }}" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3" required>{{ $aceinfo->address }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Update
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateDateTime() {
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', {
            year: 'numeric', month: 'long', day: 'numeric'
        });
        document.getElementById('current-time').textContent = new Date().toLocaleTimeString([], {
            hour: '2-digit', minute: '2-digit'
        });
    }

    updateDateTime();
    setInterval(updateDateTime, 60000);
</script>
@endpush
@endsection
