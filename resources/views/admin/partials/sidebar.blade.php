
<style>
    .sidebar {
        position: fixed;
        top: 90px; /* height of fixed navbar */
        left: 0;
        width: 250px;
        height: calc(100vh - 90px); /* full viewport height minus navbar */
        background-color:rgb(227, 210, 170); /* matching navbar */
        color: #5C5134; /* brown text */
        border-right: 1px solidrgb(176, 160, 118);
        overflow-y: auto; /* scroll if content is tall */
        padding: 1rem;
        z-index: 1020;
    }

    .sidebar .nav-link {
        color: #5C5134;
        transition: background-color 0.3s, color 0.3s;
        padding: 10px 15px;
        border-radius: 6px;
        font-weight: 600;
    }

    .sidebar .nav-link:hover {
        background-color: #E8DEC0; /* light beige hover */
        color: #3A3120;
    }

    .sidebar .nav-link.active {
        background-color: #FDF8EF; /* light background for active link */
        color: #3A3120;
        font-weight: bold;
        border-left: 4px solid #5C5134;
    }
</style>


<div class="sidebar p-3">
    <ul class="nav flex-column gap-2">
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/galleries*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">
                <i class="bi bi-image me-2"></i> Gallery
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/rooms*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}">
                <i class="bi bi-building me-2"></i> Rooms
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/events*') ? 'active' : '' }}" href="{{ route('admin.events.index') }}">
                <i class="bi bi-calendar me-2"></i> Events
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/abouts*') ? 'active' : '' }}" href="{{ route('admin.abouts.index') }}">
                <i class="bi bi-info-circle me-2"></i> About Us
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/contacts*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}">
                <i class="bi bi-telephone me-2"></i> Contact Details
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/venue_stats*') ? 'active' : '' }}" href="{{ route('admin.venue_stats.index') }}">
                <i class="bi bi-bar-chart-line me-2"></i> Venue Stats
            </a>
        </li>

         <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/experience*') ? 'active' : '' }}" href="{{ route('admin.experience.index') }}">
                <i class="bi bi-briefcase me-2"></i> Experience Section
            </a>
        </li>

         <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/aceinfos*') ? 'active' : '' }}" href="{{ route('admin.aceinfos.index') }}">
                <i class="bi bi-card-list me-2"></i> Ace Information
            </a>
        </li>
    </ul>
</div>