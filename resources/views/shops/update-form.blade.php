@extends('products.main',[
'title' => $product->code,
])

@section('content')
    <form action="{{route('shops.update',[
        'product' => $product->code,
    ])}}" method="post">
        @csrf

        <label for="">
            <b>Code</b>
            <input type="text" name="code" require value="{{$product->code}}">
        </label><br><br>

        <label for="">
            <b>Name</b>
            <input type="text" name="name" require value="{{$product->name}}">
        </label><br><br>

        <label for="">
            <b>Owner</b>
            <input type="text" name="owner"  require  value="{{$product->owner}}" step="any">
        </label><br><br>

        <label for="">
            <b>Latitude</b>
            <input type="number" name="latitude"  require value="{{$product->latitude}}" step="any">
        </label>
        <br> <br>
        <label for="">
            <b>longitude</b>
            <input type="number" name="longitude" require value="{{$product->longitude}}">
        </label>
        <br> <br>

         <label for="">
            <b>Address</b>
            <textarea name="address" id="" require cols="80" rows="10">{{$product->address}}</textarea>
        </label>
        <br> <br>
        <button type="submit">Update</button>
    </form>
@endsection