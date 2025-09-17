<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Laravel Activity')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="min-height:100vh; background: linear-gradient(135deg, #667eea, #764ba2); color:#fff;">

  <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="container text-center">
      @yield('content')
    </div>
  </div>

  <style>
    .custom-btn {
        border: none;
        border-radius: 30px;
        padding: 10px 25px;
        color: white !important;
        text-decoration: none;
        font-weight: 500;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        transition: all 0.3s ease-in-out;
    }

    .custom-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0px 6px 15px rgba(0,0,0,0.3);
    }

    /* Kulay variants */
    .btn-success-gradient {
        background: linear-gradient(135deg, #38ef7d, #11998e);
    }

    .btn-danger-gradient {
        background: linear-gradient(135deg, #ff512f, #dd2476);
    }

    .btn-primary-gradient {
        background: linear-gradient(135deg, #36d1dc, #5b86e5);
    }
</style>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @yield('scripts')
</body>
</html>
