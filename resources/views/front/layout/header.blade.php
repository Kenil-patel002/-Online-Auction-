<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">

        {{-- BRAND --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
           <img src="{{ asset('images/slider/logo1.png') }}" 
     class="rounded-circle me-2"
     alt="Logo"
     height="45">

   
 <span class="fw-semibold">Online Auction</span>
 
</a>

        {{-- TOGGLER BUTTON --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- MENU --}}
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Categories
                    </a>
                
                    <ul class="dropdown-menu">
                        @foreach($headerCategories as $cat)
                            <li>
                                <a class="dropdown-item" 
                                   href="{{ route('user.category.products', $cat->id) }}">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>


                {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.products.index') }}">Product</a>
                </li> --}}


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.auctions.index') }}">Auctions</a>
                </li>

                 {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.my-bids') }}">My Bids</a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.winners.index') }}">Winners</a>
                </li>

              {{--   <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.payments.index') }}">Payments</a>
                </li>  --}}

              
                @guest
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-light" href="{{ route('user.login') }}">
                            Login
                        </a>
                    </li>
                @else
                
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                             <li>
        <a class="dropdown-item"
           href="{{ route('user.my-bids') }}">
           🧾 My Bids
        </a>
    </li>

    <li><hr class="dropdown-divider"></li>
                           
                            <li>
    <a class="dropdown-item"
       href="#"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Logout
    </a>

    <form id="logout-form"
          action="{{ route('user.logout') }}"
          method="POST"
          style="display:none;">
        @csrf
    </form>
</li>
                            
                        </ul>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>
