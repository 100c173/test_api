<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="card-title text-success">
                    <i class="bi bi-check-circle-fill"></i> Payment Successful!
                </h1>
                <p class="card-text">Thank you for your purchase.</p>
                @if(isset($session_id))
                    <p class="text-muted">Session ID: {{ $session_id }}</p>
                @endif
                <a href="/" class="btn btn-primary">Return to Home</a>
            </div>
        </div>
    </div>
</body>
</html> 