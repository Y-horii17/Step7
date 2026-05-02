<h1>商品詳細</h1>

<p>ID: {{ $product->id }}</p>
<p>商品名: {{ $product->product_name }}</p>
<p>メーカー: {{ $product->company_name }}</p>
<p>価格: {{ $product->price }}</p>
<p>在庫: {{ $product->stock }}</p>

<a href="{{ route('products.index') }}">戻る</a>