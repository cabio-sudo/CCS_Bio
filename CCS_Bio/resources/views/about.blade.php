@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center"
     style="background: linear-gradient(135deg, #667eea, #764ba2);">
    <div class="p-5 bg-white text-black bg-opacity-75 shadow-lg rounded w-75 text-center">
        <h2 class="text-success fw-bold">About This Activity</h2>
        <p class="mt-3">
            This project was created as part of my Laravel practice.  
            It includes basic routing and Blade templating to design simple pages.
        </p>
        <p>
            The goal is to understand how to link pages together and display content neatly.
        </p>

        <!-- Buttons sa baba -->
        <div class="mt-4 d-flex justify-content-center gap-3">
            <a href="/home" class="custom-btn btn-primary-gradient">Back to Home</a>
            <a href="/contact" class="custom-btn btn-danger-gradient">Go to Contact</a>
        </div>
    </div>
</div>
@endsection
