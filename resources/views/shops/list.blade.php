@extends('shops.main',[
'title' => 'List',
])

@section('header')
<nav>
    <search class="app-cmp-search-form">
        <form action="{{route('shops.list') }}" method="get">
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
        <ul class="app-cmp-links">
            <li>
                <a href="{{route('shops.create')}}">New Shop</a>
            </li>
        </ul>
    </nav>
    {{ $products->withQueryString()->links() }}
</div>

@endsection
@section('content')
<table class="app-cmp-data-list">
    <thead>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Owner</th>
            <th>No. of Shops</th>

        </tr>
    </thead>
    @foreach($products as $product)
    <tr>
        <td>
            <a href="{{route('shops.view',[
            'product' => $product->code,]) }}">
                {{ $product->code }}
            </a>
        </td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->owner }}</td>
        <td class="app-cl-number">{{ $product->products_count }}</td>

    </tr>
    @endforeach
    <tbody>

    </tbody>
</table>
@endsection