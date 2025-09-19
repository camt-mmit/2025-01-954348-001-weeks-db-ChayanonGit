@extends('categorys.main',[
'title' => $product->code,
'titleClasses' => ['app-cl-code'],
])

@section('header')
<nav>
    <search class="app-cmp-search-form">
        <form action="{{route('categorys.add-cate-form',['product' =>$product->code,]) }}" method="get">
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
        <form action="{{route('categorys.add-cate',[
        'product' => $product->code,
        ])}}" id="add-form-add-shop" method="post">
            @csrf

        </form>


        <ul class="app-cmp-links">
            <li>
                <a href="{{route('categorys.view',['product' =>$product->code,]) }}">&lt; Back</a>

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
            <th>No of Shops</th>
            <th></th>
        </tr>
    </thead>
    @foreach($shops as $cates)
    <tr>
        <td>
            <a href="{{route('shops.view',[
            'product' => $cates->code,]) }}">
                {{ $cates->code }}
            </a>
        </td>
        <td>{{ $cates->name }}</td>
        <td>{{ $cates->category->name }}</td>
        <td>{{ $cates->price }}</td>
        <td>{{ $cates->shops_count,0}}</td>
        <td>
            <button type="submit" form="add-form-add-shop" name="category" value="{{$cates->code}}">Add</button>
        </td>
    </tr>
    @endforeach
    <tbody>

    </tbody>
</table>
@endsection