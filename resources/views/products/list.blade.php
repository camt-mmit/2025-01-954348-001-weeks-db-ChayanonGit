@extends('products.main',[
'title' => 'List',
])

@section('content')
<table class="app-cmp-data-list">
    <thead>
        <tr>
            <th>Code</th>
            <th>Name</th>
        </tr>
    </thead>
    @foreach($products as $product)
    <tr>
        <td>
            <a href="{{route('products.view',[
            'product' => $product->code,]) }}">
                {{ $product->code }}
            </a>
        </td>
        <td>{{ $product->name }}</td>
    </tr>
    @endforeach
    <tbody>

    </tbody>
</table>
@endsection