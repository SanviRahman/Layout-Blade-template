@extends('welcome')

<!-- @section('title', 'Home - MyWebsite') -->

@section('content')
<div class="row">
    <div class="col-12">
        <h1>Welcome to Our Website</h1>
        <p>This is the home page content. Navbar and footer will remain same across all pages.</p>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Featured Content</h5>
                <p class="card-text">This content is specific to the home page only.</p>
            </div>
        </div>
    </div>
</div>
@endsection