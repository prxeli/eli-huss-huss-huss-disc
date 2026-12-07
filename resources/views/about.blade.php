<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | ELI HUSS HUSS HUSS DISC</title>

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
            background: #101a35;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #26375f;
        }

        .logo {
            color: #75aaff;
            font-size: 21px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
        }

        nav a:hover {
            color: #75aaff;
        }

        .container {
            width: 86%;
            max-width: 1000px;
            margin: 80px auto;
        }

        .about {
            background: #101a35;
            border: 1px solid #26375f;
            padding: 55px;
            border-radius: 12px;
        }

        .eyebrow {
            color: #75aaff;
            letter-spacing: 3px;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 42px;
            margin-bottom: 25px;
        }

        h2 {
            color: #75aaff;
            margin: 30px 0 15px;
        }

        p {
            color: #aab6d0;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        footer {
            background: #101a35;
            border-top: 1px solid #26375f;
            padding: 25px;
            text-align: center;
            color: #aab6d0;
        }

        @media(max-width: 650px) {
            header {
                flex-direction: column;
                gap: 18px;
            }

            nav a {
                margin: 0 7px;
            }

            .about {
                padding: 30px 22px;
            }

            h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">ELI HUSS HUSS HUSS DISC</div>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('products.index') }}">Shop</a>
        <a href="{{ route('about') }}">About</a>
    </nav>
</header>

<main class="container">

    <section class="about">
        <div class="eyebrow">GET TO KNOW US</div>

        <h1>ABOUT US</h1>

        <p>
            Welcome to ELI HUSS HUSS HUSS DISC, a music store
            created for people who appreciate music and the
            experience of collecting their favorite albums.
        </p>

        <h2>Our Story</h2>

        <p>
            We believe that music is more than something we listen
            to. It is something we remember, collect, and treasure.
            Our store brings together CDs and vinyl records for
            music lovers who enjoy having their favorite albums
            in physical form.
        </p>

        <h2>Our Mission</h2>

        <p>
            Our mission is to provide music enthusiasts with a
            collection of albums they can discover, enjoy, and
            keep for years to come.
        </p>

        <h2>Music Worth Keeping.</h2>

        <p>
            Thank you for being part of our collection!
        </p>
    </section>

</main>

<footer>
    © {{ date('Y') }} ELI HUSS HUSS HUSS DISC.
    All rights reserved.
</footer>

</body>
</html>
