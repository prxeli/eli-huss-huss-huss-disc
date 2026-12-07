
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | ELI HUSS HUSS HUSS DISC</title>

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
            max-width: 750px;
            margin: 70px auto;
        }

        .contact-box {
            background: #101a35;
            border: 1px solid #26375f;
            border-radius: 12px;
            padding: 40px;
        }

        h1 {
            color: #75aaff;
            font-size: 36px;
            margin-bottom: 15px;
        }

        .intro {
            color: #aab6d0;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            background: #080d1c;
            color: white;
            border: 1px solid #34466e;
            border-radius: 7px;
            font-family: Arial, sans-serif;
        }

        textarea {
            height: 140px;
            resize: vertical;
        }

        button {
            margin-top: 22px;
            padding: 14px 25px;
            background: #3478ed;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #75aaff;
            color: #080d1c;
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

            .contact-box {
                padding: 25px;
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
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
</header>

<main class="container">

    <section class="contact-box">

        <h1>CONTACT US</h1>

        <p class="intro">
            Have questions about our CDs or vinyl records?
            We'd love to hear from you. Send us a message!
        </p>

        <form action="#" method="POST">

            @csrf

            <label>Your Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Subject</label>
            <input type="text" name="subject" placeholder="Message subject" required>

            <label>Your Message</label>
            <textarea name="message" placeholder="Write your message here..." required></textarea>

            <button type="submit">Send Message</button>

        </form>

    </section>

</main>

<footer>
    © {{ date('Y') }} ELI HUSS HUSS HUSS DISC.
    All rights reserved.
</footer>

</body>
</html>
