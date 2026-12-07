<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | ELI HUSS HUSS HUSS DISC</title>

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
            max-width: 800px;
            margin: auto;
        }

        h1 {
            color: #75aaff;
        }

        .panel {
            background: #101a35;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin: 12px 0;
            border: 1px solid #34466d;
            border-radius: 6px;
            background: #080d1c;
            color: white;
        }

        button, .back {
            display: inline-block;
            padding: 11px 18px;
            border: 0;
            border-radius: 6px;
            background: #3978e8;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .category {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #34466d;
        }

        .delete {
            background: #bd394b;
        }

        .success {
            color: #75e6a1;
        }

        .error {
            color: #ff8585;
        }

        .muted {
            color: #aab7d1;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Manage Categories</h1>
    <p class="muted">Organize your music collection.</p>

    <a href="{{ route('products.index') }}" class="back">
        Back to Shop
    </a>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <div class="panel">
        <h2>Add New Category</h2>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <input
                type="text"
                name="name"
                placeholder="Example: CDs or Vinyl Records"
                value="{{ old('name') }}"
                required
            >

            <button type="submit">Add Category</button>
        </form>
    </div>

    <div class="panel">
        <h2>Existing Categories</h2>

        @forelse($categories as $category)
            <div class="category">
                <div>
                    <strong>{{ $category->name }}</strong>
                    <p class="muted">
                        {{ $category->products_count }} products
                    </p>
                </div>

                <form
                    action="{{ route('categories.destroy', $category) }}"
                    method="POST"
                    onsubmit="return confirm('Delete this category?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete">
                        Delete
                    </button>
                </form>
            </div>
        @empty
            <p class="muted">No categories added yet.</p>
        @endforelse
    </div>

</div>
</body>
</html>