<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
    <style>
        form{
            width: 400px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        }
        a{
            text-decoration: none;
        }
    </style>
<body>
    <form action="{{route('login.post')}}" method="post">
        @csrf
        <h3 class="text-center">Form Login</h3>
        <div class="my-3 form-group">
            <label for="#" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="enter email">
        </div>
        <div class="my-3 form-group">
            <label for="#" class="form-label">password</label>
            <input type="password" name="password" class="form-control" placeholder="enter password">
        </div>
        <div class="my-3 form-group d-flex justify-content-between">
            <a href="{{route('register')}}">Don't have a account?</a></>
            <a href="#">Forget Password</a>
        </div>
        <div class="my-3 form-group d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
    </form>
</body>
</body>
</html>