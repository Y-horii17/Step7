<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <label>商品名</label>
    <input type="text" name="product_name">

    <label>価格</label>
    <input type="number" name="price">

    <label>在庫</label>
    <input type="number" name="stock">

    <label>メーカー</label>
    <select name="company_id">
        @foreach($companies as $company)
            <option value="{{ $company->id }}">
                {{ $company->company_name }}
            </option>
        @endforeach
    </select>

    <button type="submit">登録</button>
</form>