@extends('categorys.main',[
'title' => 'List',
])
@section('header')
<nav>
    <search>
        <form action="{{ route('categorys.list') }}" method="get" class="app-cmp-search-form">
            <div class="app-cmp-form-detail">
                <label for="app-criteria-term">Search</label>
                <input type="text" id="app-criteria-term" name="term" value="{{ $criteria['term'] }}" />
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
                <a href="{{route('categorys.create-form')}}">New Category</a>
            </li>
        </ul>
    </nav>

        {{ $category->withQueryString()->links() }}

</div>
@endsection
@section('content')
<table class="app-cmp-data-list">
    <thead>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>No. of Shops</th>
        </tr>
    </thead>
    @foreach($category as $product)
    <tr>
        <td>
            <a href="{{route('categorys.view',[
            'product' => $product->code,]) }}" class="app-cl-code">
                {{ $product->code }}
            </a>
        </td>
        <td>{{ $product->name }}</td>
        <td class="app-cl-number">{{ $product->products_count }}</td>

    </tr>
    @endforeach
    <tbody>

    </tbody>
</table>

@endsection