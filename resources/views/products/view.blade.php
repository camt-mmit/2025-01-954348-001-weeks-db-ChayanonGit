@extends('products.main',[
'title' => $product->name,
])

@section('header')
<nav>
    <form action="{{route('products.delete',[
        'product' => $product->code,
    ])}}" method="post" id="app-form-delete">
        @csrf
    </form>
    <ul>
        <li class="app-cmp-links">
            <a href="{{route('products.update-form',[
            'product' => $product->code,
            ])}}">Update</a>
        </li>

        <li>
            <a href="{{ route('products.view-shops', [
            'product' => $product->code,
            ]) }}">View Shops</a></li>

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
    <dt>Category</dt>
    <dd>
         <a href="{{route('categorys.view',[
            'product' => $product->category->code,]) }}" class="app-cl-code">
                {{ $product->category->name }}
            </a>
        
    </dd>

    <dt>Price</dt>
    <dd>
        <span class="app-cl-number">{{ $product->price }}</span>
    </dd>
</dl>

<pre>{{ $product->description }}</pre>
@endsection