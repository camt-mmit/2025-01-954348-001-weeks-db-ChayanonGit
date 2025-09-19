@extends('products.main',[
'title' => $product->code,
'titleClasses' => ['app-cl-code'],
])

@section('header')
<nav>
    <search class="app-cmp-search-form">
        <form action="{{route('products.add-shops-form',['product' =>$product->code,]) }}" method="get">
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
        <form action="{{route('products.add-shop',[
        'product' => $product->code,
        ])}}" id="add-form-add-shop" method="post">
            @csrf

        </form>


        <ul class="app-cmp-links">
            <li>
                <a href="{{route('products.view',['product' =>$product->code,]) }}">&lt; Back</a>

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
            <button type="submit" form="add-form-add-shop" name="shop" value="{{$shop->code}}">Add</button>
        </td>
    </tr>
    @endforeach
    <tbody>

    </tbody>
</table>
@endsection