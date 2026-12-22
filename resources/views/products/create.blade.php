<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品登録</title>
</head>
<body>
    <h1>商品登録</h1>
    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
    <form action="/products" method="POST">
        @csrf
        <p><label>タイトル <input type="text" name="title" value="{{ old('title') }}"></label></p>
        <p><label>アーティスト <input type="text" name="artist" value="{{ old('artist') }}"></label></p>
        <p><label>価格 <input type="number" name="price" value="{{ old('price') }}" min="0"></label></p>
        <p><label>在庫 <input type="number" name="stock" min="0" value="{{ old('stock', 0) }}"></label></p>
        <button type="submit">登録する</button>
    </form>
</body>
</html>
