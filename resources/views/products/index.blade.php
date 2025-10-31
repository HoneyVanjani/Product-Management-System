<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">

</head>
<body >

    <h1 class="bg-dark text-white p-3"> Products </h1>
    @if(session()->has('success'))
      <div class="alert alert-danger">
        {{ session()->get('success') }}
      </div>
    @endif
    <div class="container">
        <a type="button" class="btn btn-primary mt-3 mb-3 " href="products/create">Add Product</a>
        <table class="table table-success table-striped">
            <thead>
                <tr>
                  <th scope="col">Sr no.</th>
                  <th scope="col">Name</th>
                  <th scope="col">Image</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($products as $product)
                  <tr>
                  <th scope="row">{{$loop->index+1}}</th>
                    <td>{{$product->name}}</td>
                    <td><img class="rounded-circle" src="products/{{$product->image}}" width="50" height="50" /></td>
                    <td> 
                      <a type="button" class="btn btn-primary " href="products/{{$product->id}}/edit">Edit</a>
                      <a type="button" class="btn btn-danger " href="products/{{$product->id}}/delete">Delete</a>

                    </td>
                  </tr>
                @endforeach
              </tbody>
        </table>
    </div>
</body>
</html>
