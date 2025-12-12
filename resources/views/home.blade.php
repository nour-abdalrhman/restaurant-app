<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Restaurant</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Arial', sans-serif;
      scroll-behavior: smooth;
      background-color: #f8f9fa;
    }

 
    .navbar {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .navbar-brand, .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .navbar-brand:hover, .nav-link:hover {
      color: #ffc107 !important;
      text-shadow: 0 0 8px rgba(255,193,7,0.8);
    }

  
    .hero {
      background: url('https://images.pexels.com/photos/262978/pexels-photo-262978.jpeg') no-repeat center center;
      background-size: cover;
      color: #fff;
      min-height: 480px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.45);
    }
    .hero-content {
      position: relative;
      z-index: 2;
      padding: 0 16px;
    }
    .hero h1 {
      font-size: clamp(2rem, 4vw, 3.5rem);
      font-weight: bold;
      margin-bottom: 12px;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
    }
    .hero p {
      font-size: clamp(1rem, 2.2vw, 1.3rem);
      line-height: 1.6;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
    }
    .btn-cta {
      margin-top: 20px;
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      color: #fff;
      font-weight: 600;
      border-radius: 12px;
      padding: 12px 28px;
      border: none;
      transition: all 0.3s ease;
    }
    .btn-cta i { margin-right: 8px; }
    .btn-cta:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(245,87,108,0.4);
    }


    .section-title {
      color:#667eea;
      font-weight: 800;
    }

    .card {
      border-radius: 18px;
      transition: all 0.35s ease;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      position: relative;
      background: #fff;
    }
    .card:hover {
      transform: translateY(-8px) scale(1.015);
      box-shadow: 0 20px 50px rgba(102,126,234,0.25);
    }
    .card-img-top {
      height: 220px;
      object-fit: cover;
      background: #eee;
    }
    .card-title {
      color: #1e293b;
      font-weight: 700;
      font-size: 20px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .card-text {
      color: #64748b;
      font-size: 14px;
    }
    .price {
      color: #10b981;
      font-size: 18px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .meta {
      color: #6b7280;
      font-size: 13px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .order-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #fff;
      font-weight: 600;
      border-radius: 12px;
      padding: 10px 20px;
      border: none;
      position: absolute;
      bottom: -50px;
      left: 50%;
      transform: translateX(-50%);
      transition: all 0.3s ease;
      opacity: 0;
    }
    .card:hover .order-btn {
      bottom: 15px;
      opacity: 1;
    }
    .order-btn i { margin-right: 6px; }
    .order-btn:hover {
      transform: translateX(-50%) translateY(-2px);
      box-shadow: 0 6px 20px rgba(102,126,234,0.4);
    }


    footer {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #fff;
      padding: 30px 0;
      text-align: center;
      margin-top: 40px;
    }
    footer a {
      color: #ffc107;
      margin: 0 10px;
      text-decoration: none;
      transition: color 0.3s;
    }
    footer a:hover { color: #fff; }
    footer i { margin-right: 6px; }

    .empty-state {
      text-align: center;
      background: #fff;
      border-radius: 16px;
      padding: 40px 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.06);
      color: #6b7280;
    }
  </style>
</head>
<body>


  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('home') }}">
        <i class="bi bi-shop me-2"></i>Restaurant
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          @foreach($categories as $category)
            <li class="nav-item">
              <a class="nav-link" href="{{ route('category.filter', $category->id) }}">
                <i class="bi bi-list-ul me-1"></i>{{ $category->name }}
              </a>
            </li>
          @endforeach
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">
              <i class="bi bi-grid me-1"></i>Show All
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="hero mb-5">
    <div class="hero-content">
      <h1><i class="bi bi-emoji-smile me-2"></i>Welcome to Our Restaurant</h1>
      <p>Delicious meals prepared with passion. Enjoy a unique dining experience!</p>
      <a href="#menu" class="btn btn-cta"><i class="bi bi-card-list"></i>Explore Menu</a>
    </div>
  </section>

  <div class="container mb-5" id="menu">
    <h2 class="text-center mb-4 section-title">
      <i class="bi bi-card-list me-2"></i>Our Menu
    </h2>

    <div class="row">
      @forelse($meals as $meal)
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm">
            @if($meal->image)
              <img src="{{ asset('storage/' . $meal->image) }}" class="card-img-top" alt="{{ $meal->name }}">
            @endif

            <div class="card-body d-flex flex-column">
              <h5 class="card-title">
                <i class="bi bi-egg-fried"></i> {{ $meal->name }}
              </h5>

              <p class="card-text">
                {{ \Illuminate\Support\Str::limit($meal->description, 110) }}
              </p>

              <p class="price mt-auto">
                <i class="bi bi-cash-stack"></i> ${{ number_format($meal->price, 2) }}
              </p>

              <p class="meta">
                <i class="bi bi-tags"></i> Category: {{ $meal->category->name }}
              </p>
            </div>

            <a href="#" class="btn order-btn">
              <i class="bi bi-cart-check"></i> Order Now
            </a>
          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="empty-state">
            <h4>No meals available</h4>
            <p>Start by creating your first meal.</p>
          </div>
        </div>
      @endforelse
    </div>
  </div>


  <footer>
    <div class="container">
      <p>&copy; {{ date('Y') }} Restaurant. All rights reserved.</p>
      <p>
        <a href="#"><i class="bi bi-facebook"></i>Facebook</a> |
        <a href="#"><i class="bi bi-instagram"></i>Instagram</a> |
        <a href="#"><i class="bi bi-twitter"></i>Twitter</a>
      </p>
    </div>
  </footer>

 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>