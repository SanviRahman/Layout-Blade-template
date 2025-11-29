@extends('welcome')

<!-- @section('title', 'Contact - MyWebsite') -->

@section('content')
<div class="row">
    <div class="col-md-8">
        <h1>Contact Us</h1>
        <p>Get in touch with us through the form below.</p>
        
        <form>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" rows="5"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
</div>
@endsection