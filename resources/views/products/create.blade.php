<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Add Product</h3>

<form method="POST" action="/products">
@csrf
<input class="form-control mb-2" name="name" placeholder="Name">
<input class="form-control mb-2" name="code" placeholder="Code">
<input class="form-control mb-2" name="category" placeholder="Category">
<button class="btn btn-success">Save</button>
</form>

</body>
</html>
