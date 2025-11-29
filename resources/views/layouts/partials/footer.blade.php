<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5>MyWebsite</h5>
                <p>Your description goes here. This is a reusable footer component.</p>
            </div>
            <div class="col-md-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-light">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-light">About</a></li>
                    <li><a href="{{ route('contact') }}" class="text-light">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Contact Info</h5>
                <p class="mb-1">Email: info@example.com</p>
                <p class="mb-1">Phone: +880 1XXX-XXXXXX</p>
            </div>
        </div>
        <hr class="my-4">
        <div class="text-center">
            <p>&copy; {{ date('Y') }} MyWebsite. All rights reserved.</p>
        </div>
    </div>
</footer>