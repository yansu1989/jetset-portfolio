<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
</head>
<body>
    <h1>商品一覧</h1>
    <p><a href="/products/create">商品を登録する</a></p>
    <ul>
        @foreach ($products as $product)
            <li>
                {{ $product->title }} / {{ $product->artist }} / {{ number_format($product->price) }}円 / 在庫 {{ $product->stock }}
                <a href="/products/{{ $product->id }}/edit">編集</a>
                <form action="/products/{{ $product->id }}" method="POST" style="display: inline" onsubmit="return confirm('本当に削除しますか？')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">削除</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
