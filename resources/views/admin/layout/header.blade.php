<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Online Auction - Admin</span>
    </div>
    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-link text-danger p-0">
        Logout
    </button>
</form>

</nav>
