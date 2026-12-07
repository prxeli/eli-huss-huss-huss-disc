<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} | ELI HUSS HUSS HUSS DISC</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #080d1c;
            color: white;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .back {
            display: inline-block;
            padding: 11px 18px;
            background: #3978e8;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .product {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 35px;
            padding: 30px;
            background: #101a35;
            border-radius: 12px;
        }

        .product img {
            width: 100%;
            max-height: 450px;
            object-fit: contain;
            border-radius: 10px;
            background: #080d1c;
        }

        .details h1 {
            color: #75aaff;
        }

        .price {
            font-size: 28px;
            color: #75aaff;
            font-weight: bold;
        }

        .description {
            color: #c4cde0;
            line-height: 1.7;
        }

        .edit {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 22px;
            background: #3978e8;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .stock {
            color: #75e6a1;
        }

        @media (max-width: 700px) {
            .product {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('products.index') }}" class="back">
        ← Back to Shop
    </a>

    <div class="product">

        <div>
            @if($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                >
            @else
                <img
                    src="https://placehold.co/500x500/101a35/75aaff?text=No+Image"
                    alt="No product image available"
                >
            @endif
        </div>

        <div class="details">

            <h1>{{ $product->name }}</h1>

            <p class="price">
                ₱{{ number_format($product->price, 2) }}
            </p>

            <p>
                <strong>Category:</strong>
                {{ $product->category->name }}
            </p>

            <p class="stock">
                <strong>Stock:</strong>
                {{ $product->stock }} available
            </p>

            <h3>Description</h3>

            <p class="description">
                {{ $product->description }}
            </p>

            <a
                href="{{ route('products.edit', $product) }}"
                class="edit"
            >
                Edit Product
            </a>

        </div>

    </div>

</div>

</body>
</html>