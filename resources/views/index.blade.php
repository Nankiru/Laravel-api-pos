<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Login </title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    {{-- <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            /* background: linear-gradient(135deg, #1e3c72, #2a5298); */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style> --}}


    <h1>All Products</h1>
    <div>
        @foreach($products as $product)
            <div>
                <img width="200" height="200" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
                {{-- @php
                    dd(asset('uploads/products/' . $product->image));
                @endphp --}}
                <h2>{{ $product->name }}</h2>
                <p>{{ $product->description }}</p>
                <p>Price: ${{ $product->price }}</p>
            </div>
        @endforeach
    </div>

</body>

</html>
