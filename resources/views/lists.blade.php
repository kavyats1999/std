<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body>
    <div class="container mt-5 px-2">

        <h2 class="text-center mb-5">All Rental Products</h2>
        <div class="table-responsive">
            <table class="table table-responsive table-borderless">

                <thead>
                    <tr class="bg-light">

                        <th scope="col" width="5%">#</th>
                        <th scope="col" width="20%">Product Name</th>
                        <th scope="col" width="10%">SKU</th>
                        <th scope="col" width="20%">Available Stock</th>
                        <th scope="col" width="20%">Image</th>
                        <th colspan="2">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product as $item)
                    <tr>

                        <td>{{$item['id']}}</td>
                        <td>{{$item['name']}}</td>
                        <td>{{$item['sku']}}</td>
                        <td>{{$item['stock']}}</td>
                        <td><img src="{{url('public/Image/'.$item->image)}}" style="height:100px; width:150px;" alt="">
                        </td>

                        <td><a class="btn btn-warning" href="edits/{{$item['id']}}">Update</a></td>
                        <td><a class="btn btn-danger" href="delete/{{$item['id']}}">Delete</a></td>

                    </tr>

                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
</body>

</html>