<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">
</head>
<body>
    <h1 class="bg-black text-white p-3">Edit Product</h1>
    @if(session()->has('success'))
      <div class="alert alert-success">
        {{ session()->get('success') }}
      </div>
    @endif
    <div class="container">
        <form method="POST" action="/products/{{$product->id}}/update" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="m-2">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{old('name',$product->name)}}">
                @error('name')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="m-2">
                <label>Description</label>
                <textarea type="text" rows="4" name="description" class="form-control">{{old('description',$product->description)}}</textarea>
                @error('description')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="m-2">
                <label>Image</label>
                <input type="file" name="image" class="form-control" value="{{old('image',$product->image)}}">
                @error('image')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a type="button" class="btn btn-secondary" href="/">Back</a>
        </form>
    </div>
</body>
</html>
