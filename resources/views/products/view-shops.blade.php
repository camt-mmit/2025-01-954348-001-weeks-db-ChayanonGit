@extends('products.main',[
'title' => $product->code,
'titleClasses' => ['app-cl-code'],
])

@section('header')
<nav>
    <search class="app-cmp-search-form">
        <form action="{{route('products.view-shops',['product' =>$product->code,]) }}" method="get">
            <label for="">
                <b>Search</b>
                <input type="text" name="term" value="{{$criteria['term']}}">
            </label>
            <button type="submit">
                Search
            </button>
        </form>
    </search>

</nav>
<div class="app-cmp-links-bar">
    <nav>
        <form action="{{route('products.remove-shop',[
        'product'=>$product->code])}}" id="add-form-remove-shop" method="post">
            @csrf
        </form>

        <ul class="app-cmp-links">
            <li>
                <a href="{{route('products.view',['product' =>$product->code,]) }}">&lt; Back</a>

            </li>
            <li>
                <a href="{{route('products.add-shop',['product' =>$product->code,]) }}"> Add Shop</a>
            </li>
        </ul>

    </nav>

</div>

@endsection
@section('content')
<table class="app-cmp-data-list">
    <thead>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Owner</th>
            <th>No. of Products</th>
            <th></th>
        </tr>
    </thead>
    @foreach($shops as $shop)
    <tr>
        <td>
            <a href="{{route('shops.view',[
            'product' => $shop->code,]) }}">
                {{ $shop->code }}
            </a>
        </td>
        <td>{{ $shop->name }}</td>
        <td>{{ $shop->owner }}</td>
        <td>{{ $shop->products_count,0}}</td>
        <td>
            <button type="submit" form="add-form-remove-shop" name="shop" value="{{$shop->code}}">remove</button>
        </td>
    </tr>
    @endforeach
    <tbody>

    </tbody>
</table>
@endsection