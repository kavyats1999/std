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

        <h2 class="text-center mb-5">All Enquiries</h2>

        <form action="{{ url('e_list') }}" method="GET" style="margin-bottom: 20px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by title" />
            <button type="submit">Search</button>
        </form>

        <div class="table-responsive">
            <table class="table table-responsive table-borderless">

                <thead>
                    <tr class="bg-light">

                        <th scope="col" width="5%">#</th>
                        <th scope="col" width="20%">Title</th>
                        <th scope="col" width="10%">Starting date</th>
                        <th scope="col" width="20%">Ending date</th>

                        <th colspan="2">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enquiries as $item)
                    <tr>

                        <td>{{$item['id']}}</td>
                        <td>{{$item['title']}}</td>
                        <td>{{$item['s_date']}}</td>
                        <td>{{$item['e_date']}}</td>


                        <td><a class="btn btn-warning" href="e_edits/{{$item['id']}}">Update</a></td>
                        <td><a class="btn btn-danger" href="delete/{{$item['id']}}">Delete</a></td>

                    </tr>

                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
</body>

</html>