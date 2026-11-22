<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CODL Admin Dashboard | MAMC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark" style="background:#214a85;">
    <div class="container">
        <span class="navbar-brand fw-bold">MAMC</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold">CODL Admin Dashboard</h2>

    <p class="text-muted">
        Welcome, {{ auth()->user()->name }}!
    </p>

    <div class="row g-4 mt-3">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Pending Applications</h5>
                    <h2>0</h2>
                    <p class="text-muted mb-0">
                        Awaiting review
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Approved Applications</h5>
                    <h2>0</h2>
                    <p class="text-muted mb-0">
                        Approved proposals
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Rejected Applications</h5>
                    <h2>0</h2>
                    <p class="text-muted mb-0">
                        Rejected proposals
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5>Application Management</h5>
            <p class="text-muted">
                Review and manage UMC, SAMC, and MCE applications.
            </p>

            <button class="btn btn-primary" disabled>
                Review Applications (Coming Soon)
            </button>
        </div>
    </div>

</div>

</body>
</html>