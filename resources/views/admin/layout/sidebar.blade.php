<div class="sidebar vh-100 p-3">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard.index') }}">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.categories.index') }}">Categories</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.auctions.index') }}">Auctions</a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.bids.index') }}">Bids</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.users.index') }}">Users</a>
        </li>
        
    </ul>
</div>

<style>
    .sidebar {
        background-color: #575b5f; /* Grey background */
        color: #fff;               /* White text */
        min-height: 100vh;         /* Full height */
    }

    .sidebar .nav-link {
        color: #fff;               /* White links */
        margin-bottom: 5px;
    }

    .sidebar .nav-link:hover {
        background-color: #5a6268; /* Darker grey on hover */
        color: #fff;
        border-radius: 5px;
    }

    .sidebar .nav-link.active {
        background-color: #495057; /* Even darker grey for active link */
        color: #fff;
        border-radius: 5px;
    }

    .sidebar .nav-item .text-danger {
        color: #dc3545 !important; /* Keep logout red */
    }
</style>
