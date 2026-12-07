
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELI HUSS HUSS HUSS DISC | Products</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #080d1c;
            color: #ffffff;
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
            color: #70a5ff;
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

        nav .auth-btn {
            background: #3478ed;
            padding: 10px 15px;
            border-radius: 7px;
            color: white;
        }

        nav .auth-btn:hover {
            background: #75aaff;
            color: #080d1c;
        }

        .container {
            width: 86%;
            max-width: 1250px;
            margin: 55px auto;
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading h1 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #aab6d0;
        }

        .toolbar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        input, select {
            background: #131e39;
            color: white;
            border: 1px solid #34466e;
            padding: 13px;
            border-radius: 7px;
        }

        input {
            flex: 1;
            min-width: 200px;
        }

        button, .add-btn {
            background: #3478ed;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 25px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .card {
            background: #111b33;
            border: 1px solid #26375f;
            border-radius: 12px;
            overflow: hidden;
        }

        .card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            background: #202c49;
        }

        .no-image {
            height: 230px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9eaccb;
        }

        .card-content {
            padding: 18px;
        }

        .card h3 {
            margin-bottom: 9px;
        }

        .category, .stock {
            color: #9eaccb;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .price {
            color: #75aaff;
            font-size: 20px;
            font-weight: bold;
            margin: 12px 0;
        }

        .actions a {
            color: #85b3ff;
            margin-right: 12px;
            text-decoration: none;
        }

        .success {
            background: #123d32;
            color: #9af0c8;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .empty {
            color: #aab6d0;
            padding: 35px;
            text-align: center;
            background: #111b33;
            border-radius: 10px;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
        }

        .pagination a {
            background: #3478ed;
            color: white;
            cursor: pointer;
            transition: 0.2s;
        }

        .pagination a:hover {
            background: #75aaff;
            color: #080d1c;
        }

        .pagination span {
            background: #111b33;
            color: #75aaff;
            border: 1px solid #26375f;
        }

        .pagination .disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .pagination .active {
            background: #75aaff;
            color: #080d1c;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 7px;
                display: inline-block;
            }

            .heading h1 {
                font-size: 27px;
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
        <a href="{{ route('categories.index') }}">Categories</a>
        <a href="{{ route('products.create') }}">Add Product</a>

        @guest
            <a href="{{ route('login') }}" class="auth-btn">Login</a>
            <a href="{{ route('register') }}" class="auth-btn">Register</a>
        @else
            <a href="{{ route('dashboard') }}" class="auth-btn">Dashboard</a>
        @endguest
    </nav>
</header>

<main class="container">

    <div class="heading">
        <h1>Our Music Collection</h1>
        <p>Discover your next favorite CD or vinyl record.</p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('products.create') }}" class="add-btn">
        + Add New Product
    </a>

    <form action="{{ route('products.index') }}" method="GET" class="toolbar">

        <input
            type="text"
            name="search"
            placeholder="Search albums or artists..."
            value="{{ request('search') }}"
        >

        <select name="category">
            <option value="">All Categories</option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Search</button>

    </form>

    @if($products->count())

        <div class="products">

            @foreach($products as $product)

                <div class="card">

                    @if($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    @else
                        <div class="no-image">No album image yet</div>
                    @endif

                    <div class="card-content">

                        <h3>{{ $product->name }}</h3>

                        <p class="category">
                            {{ $product->category->name }}
                        </p>

                        <p class="price">
                            ₱{{ number_format($product->price, 2) }}
                        </p>

                        <p class="stock">
                            Stock: {{ $product->stock }}
                        </p>

                        <div class="actions">
                            <a href="{{ route('products.show', $product) }}">View</a>
                            <a href="{{ route('products.edit', $product) }}">Edit</a>
                        </div>

                    </div>
                </div>

            @endforeach

        </div>

        <div class="pagination">
            {{ $products->withQueryString()->links('pagination::simple-tailwind') }}
        </div>

    @else

        <div class="empty">
            <h2>No products found yet.</h2>
            <p>Add your first CD or vinyl record to get started!</p>
        </div>

    @endif

</main>

</body>
</html>
