<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GitHub Explorer')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #0d1117; color: #e6edf3; font-family: -apple-system, sans-serif; }
        .navbar { background-color: #161b22 !important; border-bottom: 1px solid #30363d; }
        .card { background-color: #161b22; border: 1px solid #30363d; color: #e6edf3; }
        .card-header { background-color: #21262d; border-bottom: 1px solid #30363d; }
        .badge-lang { background-color: #388bfd22; color: #79c0ff; border: 1px solid #388bfd; }
        .repo-card:hover { border-color: #388bfd; transition: border-color 0.2s; }
        .text-muted { color: #8b949e !important; }
        .btn-github { background-color: #238636; border: none; color: white; }
        .btn-github:hover { background-color: #2ea043; color: white; }
        a { color: #58a6ff; } a:hover { color: #79c0ff; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('github.index') }}">
      <i class="fab fa-github me-2"></i>GitHub Explorer
    </a>
    <form class="d-flex" action="{{ route('github.search') }}" method="GET">
      <input class="form-control me-2" type="search" name="q"
             placeholder="Rechercher des dépôts..." value="{{ request('q') }}">
      <button class="btn btn-github" type="submit">
        <i class="fas fa-search"></i>
      </button>
    </form>
  </div>
</nav>
<div class="container my-4">
  @if ($errors->any())
    <div class="alert alert-danger">
      @foreach ($errors->all() as $error) <p class="mb-0">{{ $error }}</p> @endforeach
    </div>
  @endif
  @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
