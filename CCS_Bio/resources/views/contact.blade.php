@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center"
     style="background: linear-gradient(135deg, #667eea, #764ba2);">
    <div class="p-5 bg-white text-black bg-opacity-75 shadow-lg rounded w-75">
        <h2 class="text-danger fw-bold text-center">Contact Us</h2>
        <p class="mb-4 text-center">
            Got questions? You can send a message using this simple form.
        </p>

        <form class="text-start">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" placeholder="Enter your name">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea class="form-control" rows="4" placeholder="Type your message"></textarea>
            </div>
            <button type="submit" class="custom-btn btn-danger-gradient w-100">Send</button>
        </form>

        <!-- Buttons sa baba -->
        <div class="mt-4 d-flex justify-content-center gap-3">
            <a href="/home" class="custom-btn btn-primary-gradient">Back to Home</a>
            <a href="/about" class="custom-btn btn-success-gradient">Go to About</a>
        </div>
    </div>
</div>
@endsection
