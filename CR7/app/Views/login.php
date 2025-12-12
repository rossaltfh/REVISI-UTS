<!DOCTYPE html>
<html>
<head>
    <title>Login KONTER CR7</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <h3 class="mb-4 text-center">Login KONTER CR7</h3>
            <form action="index.php?c=auth&m=login" method="post">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>

            <p>Belum punya akun? <a href="index.php?c=auth&m=register">Daftar</a></p>

        </div>
    </div>
</div>

</body>
</html>
