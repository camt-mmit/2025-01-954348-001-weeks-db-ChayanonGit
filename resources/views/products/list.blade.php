@extends('products.main',[
'title' => 'List',
])
@section('header')
<nav>
    <search>
        <form action="{{ route('products.list') }}" method="get" class="app-cmp-search-form">
            <div class="app-cmp-form-detail">
                <label for="app-criteria-term">Search</label>
                <input type="text" id="app-criteria-term" name="term" value="{{ $criteria['term'] }}" />

                <label for="app-criteria-min-price">Min Price</label>
                <input type="number" id="app-criteria-min-price" name="minPrice" value="{{ $criteria['minPrice'] }}"
                    step="any" />

                <label for="app-criteria-max-price">Max Price</label>
                <input type="number" id="app-criteria-max-price" name="maxPrice" value="{{ $criteria['maxPrice'] }}"
                    step="any" />
            </div>

            <div class="app-cmp-form-actions">
                <button type="submit" class="primary">Search</button>
                <a href="{{ route('products.list') }}">
                    <button type="button" class="accent">X</button>
                </a>
            </div>
        </form>
    </search>

</nav>
<div class="app-cmp-links-bar">
    <nav>
        <ul class="app-cmp-links">
            <li >
                <a href="{{route('products.create')}}">New Product</a>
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
            <th>Price</th>
            <th>Category</th>
            <th>No. of Shops</th>
        </tr>
    </thead>
    @foreach($products as $product)
    <tr>
        <td>
            <a href="{{route('products.view',[
            'product' => $product->code,]) }}" class="app-cl-code">
                {{ $product->code }}
            </a>
        </td>
        <td>{{ $product->name }}</td>
        <td class="app-cl-number">{{number_format($product->price)}}</td>
        <td>
        {{ $product->category->name }}</td>
        <td class="app-cl-number">{{ $product->shops_count }}</td>

    </tr>
    @endforeach
    <tbody>

    </tbody>
</table>

@endsection