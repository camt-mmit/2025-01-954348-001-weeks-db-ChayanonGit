@extends('shops.main',[
'title' => $product->name,
])
@section('header')
<nav>
    <form action="{{route('shops.delete',[
        'product' => $product->code,
    ])}}" method="post" id="app-form-delete">
        @csrf
    </form>
    <ul>
        <li class="app-cmp-links">
            <a href="{{route('shops.update-form',[
            'product' => $product->code,
            ])}}">Update</a>
        </li>

        <li>
            <a href="{{ route('shops.view-products', [
            'product' => $product->code,
            ]) }}">View Products</a></li>
        <li>

            <button type="submit" form="app-form-delete">Delete</button>
        </li>
    </ul>
</nav>
@endsection
@section('content')
<dl class="app-cmp-data-detail">
    <dt>Code</dt>
    <dd>
        {{ $product->code }}
    </dd>

    <dt>Name</dt>
    <dd>
        {{ $product->name }}
    </dd>

    <dt>Owner</dt>
    <dd>
        {{ $product->owner }}
    </dd>

    <dt>Location</dt>
    <dd>
        {{ $product->latitude .' , '. $product->longitude}}
    </dd>
    <dt>Address</dt>
    <dd>
        <pre>{{ $product->address }}</pre>
    </dd>
</dl>

@endsection