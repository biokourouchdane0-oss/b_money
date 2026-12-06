<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08784e">
    <title>{{ $title }} · B Money</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body{min-height:100vh;display:grid;place-items:center;background:#f5f8f6;color:#14271d;font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;padding:24px}.error-card{width:min(100%,540px);border:1px solid #e5ece7;border-radius:24px;box-shadow:0 22px 55px #10251c12}.brand{font-weight:850;font-size:22px;letter-spacing:-1px;color:#08784e;text-decoration:none}.error-code{font-size:12px;letter-spacing:.12em;font-weight:800;color:#08784e;background:#e8f5ed;border-radius:50px;padding:7px 11px}h1{font-weight:800;letter-spacing:-.04em}.text-muted{color:#6a7b71!important}
    </style>
</head>
<body>
    <main class="card error-card p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-center mb-4"><a class="brand" href="{{ route('home') }}">b•money.</a><span class="error-code">ERREUR {{ $status }}</span></div>
        <h1 class="h2 mb-3">{{ $title }}</h1>
        <p class="text-muted mb-4">{{ $message }}</p>
        <div class="d-flex flex-wrap gap-2"><a class="btn btn-success rounded-pill px-4" href="{{ route('home') }}">Retour à l’accueil</a><a class="btn btn-outline-success rounded-pill px-4" href="{{ route('login') }}">Connexion</a></div>
    </main>
</body>
</html>
