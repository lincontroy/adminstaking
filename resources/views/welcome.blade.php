<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staking App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1 class="display-4">Welcome to Staking App</h1>
                <p class="lead">A simple staking platform management system</p>
                <hr class="my-4">
                <p>Access the admin panel to manage staking pools, users, transactions, and more.</p>
                <a class="btn btn-primary btn-lg" href="{{ route('admin.dashboard') }}" role="button">
                    Go to Admin Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>