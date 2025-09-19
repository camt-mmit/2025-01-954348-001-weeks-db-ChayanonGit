@extends('products.main',[
'title' => 'Create',
])

@section('content')
    <form action="{{route('products.create')}}" method="post">
        @csrf

        <label for="">
            <b>Code</b>
            <input type="text" name="code" require>
        </label><br>

        <label for="">
            <b>Name</b>
            <input type="text" name="name" require>
        </label><br>

        <label for="">
            <b>Category</b>
            <select name="category" id="">
                <option value="" selected>---Please Select---</option>
                @foreach($category as $cate)
                    <option  value="{{$cate->code}}">{{$cate->code}}{{$cate->name}}</option>
                @endforeach
            </select>
        </label><br>

        <label for="">
            <b>Price</b>
            <input type="number" name="price" step="any" require>
        </label><br>

        <label for="">
            <b>Description</b>
            <textarea name="description" id="" require cols="80" rows="10"></textarea>
        </label><br>

        <button type="submit">Create</button>
    </form>
@endsection