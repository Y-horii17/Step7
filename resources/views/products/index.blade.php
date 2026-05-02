<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<<div class="search-form">
    <form method="GET" action="{{ url('/products') }}">
        <input type="text" name="keyword" value="{{ request('keyword') }}">

        <select name="company_id">
            <option value="">メーカー選択</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}"
                    {{ request('company_id') == $company->id ? 'selected' : '' }}>
                    {{ $company->company_name }}
                </option>
@endforeach
</select>

    <button type="submit">検索</button>
</form>

<a href="{{ route('products.create') }}">新規登録</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>商品名</th>
        <th>メーカー</th>
        <th>操作</th>
    </tr>

    @foreach($products as $product)
<tr>
    <td>{{ $product->id }}</td>
    <td>{{ $product->product_name }}</td>
    <td>{{ $product->company_name }}</td>

    <td>
        <a href="{{ url('/products/edit/' . $product->id) }}">編集</a>
        <a href="{{ url('/products/' . $product->id) }}">詳細</a>

        <form action="{{ url('/products/' . $product->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')

            <button type="submit" onclick="return confirm('本当に削除しますか？')">
                削除
            </button>
        </form>
    </td>
</tr>
@endforeach

</table>
</div>

</body>
</html>