<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background-color: #FFF8E7;
}

.card{
    border-radius: 20px;
}

.btn-maroon{
    background-color: #800000;
    color: white;
}

.btn-maroon:hover{
    background-color: #660000;
    color: white;
}

.judul{
    color: #800000;
    font-weight: bold;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow mt-5 border-0">

<div class="card-body p-4">

<h2 class="text-center judul mb-4">
LOGIN
</h2>

<form action="proses_login.php" method="POST">

<div class="mb-3">

<label>
Username
</label>

<input type="text" 
name="username" 
class="form-control">

</div>

<div class="mb-3">

<label>
Password
</label>

<input type="password" 
name="password" 
class="form-control">

</div>

<button type="submit" 
class="btn btn-maroon w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>