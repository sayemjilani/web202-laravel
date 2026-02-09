<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Product List</h3>

<a href="/products/create" class="btn btn-primary mb-3">Add Product</a>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Code</th>
    <th>Category</th>
</tr>

@foreach($products as $p)
<tr>
    <td>{{ $p->id }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->code }}</td>
    <td>{{ $p->category }}</td>
</tr>
@endforeach

</table>

</body>
</html>
