@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center"
     style="background: linear-gradient(135deg, #667eea, #764ba2);">
    <div class="p-5 bg-white bg-opacity-75 shadow-lg rounded text-center w-75">
        <h1 class="fw-bold text-primary">Welcome to Our Laravel Activity</h1>
        <p class="lead text-muted">
            This is the Home page where you can explore and navigate to other sections
            of our Laravel project. Enjoy browsing and testing the routes!
        </p>

        <!-- Buttons sa baba -->
        <div class="mt-4 d-flex justify-content-center gap-3">
            <a href="/about" class="btn custom-btn-success">Go to About</a>
            <a href="/contact" class="btn custom-btn-danger">Go to Contact</a>
        </div>
    </div>
</div>

<style>
    .custom-btn-success {
        background: linear-gradient(135deg, #38ef7d, #11998e);
        color: white;
        border: none;
        border-radius: 30px;
        padding: 10px 25px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        transition: 0.3s;
    }
    .custom-btn-success:hover {
        transform: translateY(-3px);
        box-shadow: 0px 6px 15px rgba(0,0,0,0.3);
    }

    .custom-btn-danger {
        background: linear-gradient(135deg, #ff512f, #dd2476);
        color: white;
        border: none;
        border-radius: 30px;
        padding: 10px 25px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        transition: 0.3s;
    }
    .custom-btn-danger:hover {
        transform: translateY(-3px);
        box-shadow: 0px 6px 15px rgba(0,0,0,0.3);
    }
</style>
@endsection
