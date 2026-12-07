<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product | ELI HUSS HUSS HUSS DISC</title>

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
            max-width: 700px;
            margin: auto;
        }

        h1 {
            color: #75aaff;
        }

        .form-container {
            background: #101a35;
            padding: 30px;
            border-radius: 12px;
            margin-top: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: 1px solid #34466d;
            border-radius: 6px;
            background: #080d1c;
            color: white;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            background: #3978e8;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .current-image {
            width: 150px;
            height: 150px;
            object-fit: contain;
            display: block;
            margin-top: 12px;
            background: #080d1c;
            border-radius: 8px;
        }

        .error {
            color: #ff8585;
        }

        .hint {
            color: #aab7d1;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Product</h1>

    <p>Update your music collection.</p>

    <a href="{{ route('products.index') }}" class="back">
        ← Back to Shop
    </a>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <div class="form-container">

        <form
            action="{{ route('products.update', $product) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <label>Product Name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $product->name) }}"
                required
            >

            <label>Category</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label>Description</label>
            <textarea name="description" required>{{ old('description', $product->description) }}</textarea>

            <label>Price (₱)</label>
            <input
                type="number"
                name="price"
                step="0.01"
                min="0"
                value="{{ old('price', $product->price) }}"
                required
            >

            <label>Stock Quantity</label>
            <input
                type="number"
                name="stock"
                min="0"
                value="{{ old('stock', $product->stock) }}"
                required
            >

            <label>Current Product Image</label>

            @if($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="current-image"
                >
            @else
                <p class="hint">No image uploaded yet.</p>
            @endif

            <label>Replace Product Image (Optional)</label>
            <input
                type="file"
                name="image"
                accept="image/*"
            >

            <p class="hint">
                Leave this empty if you want to keep the current image.
            </p>

            <button type="submit">Update Product</button>

        </form>

    </div>

</div>

</body>
</html>