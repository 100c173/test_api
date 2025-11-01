<!DOCTYPE html>
<html>
<head>
    <title>Stripe Payment Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body text-center">
                <h2>Test Product: T-Shirt</h2>
                <p class="lead">Price: $20.00</p>
                <a href="{{ route('stripe') }}" class="btn btn-primary btn-lg">Pay with Stripe</a>
            </div>
        </div>
    </div>
</body>
</html>