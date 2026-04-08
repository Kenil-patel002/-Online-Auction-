<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">

        <div class="row">

            {{-- About --}}
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Online Auction</h5>
                <p class="text small">
                    Buy and sell products through secure live bidding.
                    Transparent system with real-time updates.
                </p>
            </div>

            {{-- Quick Links --}}
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="{{ route('user.auctions.index') }}" class="text-white text-decoration-none">Auctions</a></li>
                    <li><a href="{{ route('user.login') }}" class="text-white text-decoration-none">Login</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Contact</h5>
                <p class="small mb-1">📍 Surat, India</p>
                <p class="small mb-1">📞 +91 9876543210</p>
                <p class="small">✉ support@onlineauction.com</p>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center small text-muted">
            © {{ date('Y') }} Online Auction | All Rights Reserved
        </div>

    </div>
</footer>