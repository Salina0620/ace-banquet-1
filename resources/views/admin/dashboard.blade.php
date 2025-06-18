@extends('admin.layouts.main')

@section('content')

<style>
   .brown-card {
    background-color:rgb(202, 166, 109); /* dark warm brown */
    color: #F5E1A4;           /* light warm cream text */
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(93, 58, 0, 0.3);
    transition: transform 0.2s ease;
}

.brown-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(93, 58, 0, 0.5);
}

.card-title {
    font-weight: 600;
    font-size: 18px;
    margin-bottom: 10px;
    color: #F5E1A4; /* keep title text light */
}

.card-text {
    font-size: 32px;
    font-weight: bold;
    color: #FFF8DC; /* very light cream for count */
}

</style>

<div class="banner mt-3 text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Welcome Admin</h2>
        <p><span id="current-date"></span></p>
    </div>
    <div>
        <h2 id="current-time"></h2>
    </div>
</div>

<script>
    document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    document.getElementById('current-time').textContent = new Date().toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
    });
</script>

<div class="row g-4">
    <div class="col-md-3">
        <div class="brown-card">
            <h5 class="card-title">Total Rooms</h5>
            <p class="card-text">{{ $roomCount }}</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="brown-card">
            <h5 class="card-title">Total Events</h5>
            <p class="card-text">{{ $eventCount }}</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="brown-card">
            <h5 class="card-title">Gallery Items</h5>
            <p class="card-text">{{ $galleryCount }}</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="brown-card">
            <h5 class="card-title">Contact Messages</h5>
            <p class="card-text">{{ $contactCount }}</p>
        </div>
    </div>
</div>



@endsection
