<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品編集</title>
</head>
<body>
    <h1>商品編集</h1>
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form action="/products/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT')
        <p><label>タイトル <input type="text" name="title" value="{{ old('title', $product->title) }}"></label></p>
        <p><label>アーティスト <input type="text" name="artist" value="{{ old('artist', $product->artist) }}"></label></p>
        <p><label>価格 <input type="number" name="price" min="0" value="{{ old('price', $product->price) }}"></label></p>
        <p><label>在庫 <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}"></label></p>
        <button type="submit">更新する</button>
    </form>
</body>
</html>
 