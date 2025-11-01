
<!DOCTYPE html>
<html>
<head>
    <title>Payment Cancelled</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="card-title text-warning">
                    <i class="bi bi-x-circle"></i> Payment Cancelled
                </h1>
                <p class="card-text">Your payment was cancelled.</p>
                <p class="text-muted">Time: {{ $time }}</p>
                <a href="/" class="btn btn-primary">Return to Home</a>
            </div>
        </div>
    </div>
</body>
</html> 
