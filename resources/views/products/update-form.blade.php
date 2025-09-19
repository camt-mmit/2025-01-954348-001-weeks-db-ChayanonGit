@extends('products.main',[
'title' => $products->code,
])

@section('content')
<form action="{{route('products.update',[
        'product' => $products->code,
    ])}}" method="post">
    @csrf

    <label for="">
        <b>Code</b>
        <input type="text" name="code" require value="{{$products->code}}">
    </label><br>

    <label for="">
        <b>Name</b>
        <input type="text" name="name" require value="{{$products->name}}">
    </label><br>

    <label for="">
        <b>Category</b>
        <select name="category" id="">
            @foreach($category as $cate)
            <option value="{{$cate->code}}"
            @if($products->category->code === $cate->code) selected 
            @endif
            >
            [{{ $cate->code }}] {{ $cate->name }}</option>
            @endforeach
        </select>
    </label><br>



    <label for="">
        <b>Price</b>
        <input type="number" name="price" step="any" require value="{{$products->price}}">
    </label><br>

    <label for="">
        <b>Description</b>
        <textarea name="description" id="" require cols="80" rows="10">{{$products->description}}</textarea>
    </label><br>

    <button type="submit">Update</button>
</form>
@endsection