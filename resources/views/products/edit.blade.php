<form action="{{ url('/products/update/' . $product->id) }}" method="POST">
    @csrf

    <label>商品名</label>
    <input type="text" name="product_name" value="{{ $product->product_name }}">

    <label>価格</label>
    <input type="number" name="price" value="{{ $product->price }}">

    <label>在庫</label>
    <input type="number" name="stock" value="{{ $product->stock }}">

    <label>メーカー</label>
    <select name="company_id">
        @foreach($companies as $company)
            <option value="{{ $company->id }}"
                {{ $product->company_id == $company->id ? 'selected' : '' }}>
                {{ $company->company_name }}
            </option>
        @endforeach
    </select>

    <button type="submit">更新</button>
</form>