<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @foreach            ($products as $product)
        <h2>{{ $product['name'] }}</h2>
        <h2>{{ $product['price'] }}</h2>
    @endforeach
</body>
</html>