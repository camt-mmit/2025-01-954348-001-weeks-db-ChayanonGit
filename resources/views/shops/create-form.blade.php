@extends('products.main',[
'title' => 'Create',
])

@section('content')
<form action="{{route('shops.create')}}" method="post">
    @csrf

    <div class="app-cmp-form-detail">

        <label for="">
            <b>Code</b>
            <input type="text" name="code" require>

        </label>
        <br> <br>

        <label for="">
            <b>Name</b>
            <input type="text" name="name" require>
        </label>
        <br> <br>

        <label for="">
            <b>Owner</b>
            <input type="text" name="owner" require>
        </label><br> <br>

        <label for="">
            <b>Latitude</b>
            <input type="number" name="latitude" require>
        </label>
        <br> <br>
        <label for="">
            <b>longitude</b>
            <input type="number" name="longitude" require>
        </label>
        <br> <br>

        <label for="">
            <b>Address</b>
            <textarea name="address" id="" require cols="80" rows="10"></textarea>
        </label>
        <br> <br>

    </div>
    <div class="app-cmp-form-actions">
        <button type="submit">Create</button>
    </div>
</form>
@endsection