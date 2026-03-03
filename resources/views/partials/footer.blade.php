<footer class="bg-dark text-white mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row">

            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">T3MPLEX</h5>
                <p class="text-secondary">
                    Digital solutions for modern businesses.
                    We build scalable systems using Laravel & modern technologies.
                </p>
            </div>

            <div class="col-md-4 mb-4">
                <h6 class="fw-semibold">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-decoration-none text-secondary">Home</a></li>
                    <li><a href="{{ route('services.index') }}" class="text-decoration-none text-secondary">Services</a></li>
                    <li><a href="{{ route('solutions.index') }}" class="text-decoration-none text-secondary">Solutions</a></li>
                    <li><a href="{{ route('contact') }}" class="text-decoration-none text-secondary">Contact</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h6 class="fw-semibold">Contact</h6>
                <p class="text-secondary mb-1">Email: info@t3mplex.com</p>
                <p class="text-secondary mb-1">Phone: +855 12 345 678</p>
                <p class="text-secondary">Phnom Penh, Cambodia</p>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center small text-secondary">
            © {{ date('Y') }} T3MPLEX. All rights reserved.
        </div>
    </div>
</footer>