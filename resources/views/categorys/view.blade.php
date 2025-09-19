@extends('categorys.main',[
'title' => $product->name,
])
@section('header')
<nav>
    <form action="{{route('categorys.delete',[
        'product' => $product->code,
    ])}}" method="post" id="app-form-delete">
        @csrf
    </form>
    <ul>
        <li class="app-cmp-links">
            <a href="{{route('categorys.update-form',[
            'product' => $product->code,
            ])}}">Update</a>
        </li>

        <li>
            <a href="{{ route('categorys.view-products', [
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


    <dt>Description</dt>
    <dd>
        <pre>{{ $product->description }}</pre>
    </dd>
</dl>

@endsection