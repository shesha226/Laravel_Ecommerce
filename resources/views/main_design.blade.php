@php use Illuminate\Support\Str; @endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giftos - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .hero {
            padding: 100px 0;
            background: #f8f9fa;
            text-align: center;
        }

        .product-card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            margin-bottom: 30px;
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            margin-top: 10px;
            border-radius: 5px;
        }

        .footer {
            background: #343a40;
            color: #fff;
            padding: 30px 0;
        }

        .footer a {
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">Giftos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#shop">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="#whyus">Why Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonial">Testimonial</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>

                    @if(Auth::check())
                    @if(Auth::user()->role == 'admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                    @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @endif

                    <!-- Logout -->
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link" style="display:inline; padding:0; margin:0;">
                                Logout
                            </button>
                        </form>
                    </li>
                    @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Welcome To Our <strong>Gift Shop</strong></h1>
            <p>Sequi perspiciatis nulla reiciendis, rem, tenetur impedit, eveniet non necessitatibus error distinctio
                mollitia suscipit. Nostrum fugit doloribus consequatur distinctio esse, possimus maiores aliquid
                repellat beatae cum, perspiciatis enim, accusantium perferendis.</p>
            <a href="#contact" class="btn btn-primary">Contact Us</a>
        </div>
    </section>

    <!-- Latest Products -->
    <section id="shop" class="py-5">
        @yield('index')
        @yield('produt_deatail')
    </section>

    <!-- Contact Form -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="mb-4">Contact Us</h2>
            <form action="" method="POST">
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-4"><input type="text" class="form-control" name="name" placeholder="Name"></div>
                    <div class="mb-3 col-md-4"><input type="email" class="form-control" name="email" placeholder="Email"></div>
                    <div class="mb-3 col-md-4"><input type="text" class="form-control" name="phone" placeholder="Phone"></div>
                </div>
                <div class="mb-3"><textarea class="form-control" name="message" rows="4" placeholder="Message"></textarea></div>
                <button class="btn btn-primary" type="submit">SEND</button>
            </form>
        </div>
    </section>

    <!-- About & Newsletter -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3>ABOUT US</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet,
                        consectetur adipiscing elit, sed doLorem ipsum dolor sit amet.</p>
                </div>
                <div class="col-md-6">
                    <h3>Newsletter</h3>
                    <form class="d-flex" action="" method="POST">
                        @csrf
                        <input type="email" class="form-control me-2" name="email" placeholder="Enter your email">
                        <button class="btn btn-primary" type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p>NEED HELP? Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            <p>CONTACT US: Gb road 123 London UK | +01 12345678901 | demo@gmail.com</p>
            <p>© All Rights Reserved By Web Tech Knowledge</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>