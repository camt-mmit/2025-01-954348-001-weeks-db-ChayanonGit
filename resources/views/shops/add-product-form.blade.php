@extends('products.main',[
'title' => $shop->code,
'titleClasses' => ['app-cl-code'],
])

@section('header')
<nav>
    <search class="app-cmp-search-form">
        <form action="{{route('products.add-shops-form',['product' =>$shop->code,]) }}" method="get">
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
        <form action="{{route('shops.add-product',[
        'product' => $shop->code,
        ])}}" id="add-form-add-product" method="post">
            @csrf

        </form>


        <ul class="app-cmp-links">
            <li>
                <a href="{{route('shops.view',['product' =>$shop->code,]) }}">&lt; Back</a>

            </li>
        </ul>

    </nav>
        {{ $shops->withQueryString()->links() }}




</div>

@endsection
@section('content')
<table class="app-cmp-data-list">
    <colgroup>
        <col style="width: 5ch;">
        <col>
        <col>
        <col style="width: 4ch;">
        <co style="width: 0px;" l>
    </colgroup>
    <thead>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Cate</th>
            <th>Price</th>
            <th>No. of Products</th>
            <th></th>
        </tr>
    </thead>
    @foreach($shops as $product)
    <tr>
        <td>
            <a href="{{route('shops.view',[
            'product' => $product->code,]) }}">
                {{ $product->code }}
            </a>
        </td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->category->name }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->shops_count,0}}</td>
        <td>
            <button type="submit" form="add-form-add-product" name="product" value="{{$product->code}}">Add</button>
        </td>
    </tr>
    @endforeach
        <tbody>

    </tbody>
</table>
@endsection