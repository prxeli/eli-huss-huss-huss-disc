
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | ELI HUSS HUSS HUSS DISC</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #080d1c;
            color: white;
        }

        header {
            background: #101a35;
            padding: 22px 7%;
            border-bottom: 1px solid #26375f;
        }

        header a {
            color: #75aaff;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 650px;
            margin: 45px auto;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #aab6d0;
            margin-bottom: 30px;
        }

        form {
            background: #111b33;
            padding: 30px;
            border: 1px solid #26375f;
            border-radius: 12px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            background: #080d1c;
            color: white;
            border: 1px solid #34466e;
            border-radius: 7px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #3478ed;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #2462ce;
        }

        .error {
            color: #ff8888;
            font-size: 13px;
            margin-top: 6px;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #75aaff;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <a href="{{ route('products.index') }}">
        ELI HUSS HUSS HUSS DISC
    </a>
</header>

<div class="container">

    <a class="back" href="{{ route('products.index') }}">
        ← Back to Products
    </a>

    <h1>Add New Product</h1>
    <p class="subtitle">Add a CD or vinyl record to your collection.</p>

    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Product Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="error">{{ $message }}</p> @enderror

        <label>Description</label>
        <textarea name="description" required>{{ old('description') }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label>Price (₱)</label>
        <input type="number" name="price" step="0.01"
               min="0" value="{{ old('price') }}" required>
        @error('price') <p class="error">{{ $message }}</p> @enderror

        <label>Stock Quantity</label>
        <input type="number" name="stock" min="0"
               value="{{ old('stock', 0) }}" required>
        @error('stock') <p class="error">{{ $message }}</p> @enderror

        <label>Album Cover Image</label>
        <input type="file" name="image" accept="image/*">
        @error('image') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Save Product</button>

    </form>

</div>

</body>
</html>
