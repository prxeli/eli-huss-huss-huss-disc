
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELI HUSS HUSS HUSS DISC</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #080d1c;
            color: white;
        }

        header {
            padding: 24px 7%;
            background: #101a35;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #26375f;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
            color: #75aaff;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
        }

        nav a:hover {
            color: #75aaff;
        }

        .hero {
            min-height: 650px;
            padding: 65px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 45px;
            background: linear-gradient(
                110deg,
                #080d1c,
                #101a35
            );
        }

        .hero-text {
            max-width: 520px;
        }

        .hero-text .eyebrow {
            color: #75aaff;
            letter-spacing: 4px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .hero-text h1 {
            font-size: clamp(42px, 6vw, 75px);
            line-height: 1.05;
            margin-bottom: 22px;
        }

        .hero-text p {
            color: #aab6d0;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .shop-btn {
            display: inline-block;
            padding: 15px 30px;
            background: #3478ed;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .hero-art {
            width: 48%;
            max-width: 560px;
        }

        .hero-art img {
            width: 100%;
            display: block;
            border-radius: 12px;
            box-shadow: 0 20px 60px #0008;
        }

        .featured {
            padding: 65px 7%;
            text-align: center;
        }

        .featured h2 {
            font-size: 32px;
            color: #75aaff;
            margin-bottom: 15px;
        }

        .featured p {
            color: #aab6d0;
            line-height: 1.7;
        }

        footer {
            background: #101a35;
            padding: 25px;
            text-align: center;
            color: #aab6d0;
            border-top: 1px solid #26375f;
        }

        @media(max-width: 750px) {
            header {
                flex-direction: column;
                gap: 18px;
            }

            nav a {
                margin: 0 8px;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 55px;
            }

            .hero-art {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">ELI HUSS HUSS HUSS DISC</div>

    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('products.index') }}">Shop</a>
        <a href="{{ route('categories.index') }}">Categories</a>
    </nav>
</header>

<section class="hero">

    <div class="hero-text">
        <div class="eyebrow">WELCOME TO ELI HUSS HUSS HUSS DISC</div>

        <h1>YOUR MUSIC.<br>YOUR COLLECTION.</h1>

        <p>
            Discover music that speaks to you.
            Explore your favorite albums, CDs, and vinyl records
            in one place.
        </p>

        <a href="{{ route('products.index') }}" class="shop-btn">
            SHOP NOW →
        </a>
    </div>

    <div class="hero-art">
        <img
            src="{{ asset('images/never-enough.jpg') }}"
            alt="Daniel Caesar Never Enough album cover"
        >
    </div>

</section>

<section class="featured">
    <h2>Music Worth Keeping</h2>
    <p>
        From CDs to vinyl records, find the albums
        you will want in your collection.
    </p>
</section>

<footer>
    © {{ date('Y') }} ELI HUSS HUSS HUSS DISC. All rights reserved.
</footer>

</body>
</html>
