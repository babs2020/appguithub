@extends('layouts.app')
@section('title', $user['login'] . ' — GitHub Explorer')

@section('content')
<div class="row">
  {{-- Colonne profil --}}
  <div class="col-md-3 mb-4">
    <div class="card">
      <div class="card-body text-center">
        <img src="{{ $user['avatar_url'] }}" class="rounded-circle mb-3" width="100">
        <h5 class="mb-0">{{ $user['name'] ?? $user['login'] }}</h5>
        <small class="text-muted">{{ '@' . $user['login'] }}</small>
        @if(!empty($user['bio']))
          <p class="mt-2 small">{{ $user['bio'] }}</p>
        @endif
        <hr style="border-color:#30363d">
        <div class="row text-center">
          <div class="col-4">
            <strong>{{ $user['public_repos'] }}</strong>
            <div class="small text-muted">Repos</div>
          </div>
          <div class="col-4">
            <strong>{{ $user['followers'] }}</strong>
            <div class="small text-muted">Followers</div>
          </div>
          <div class="col-4">
            <strong>{{ $user['following'] }}</strong>
            <div class="small text-muted">Following</div>
          </div>
        </div>
        <a href="{{ $user['html_url'] }}" target="_blank"
           class="btn btn-github btn-sm mt-3 w-100">
          <i class="fab fa-github me-1"></i>Voir sur GitHub
        </a>
      </div>
    </div>
    {{-- Formulaire recherche utilisateur --}}
    <div class="card mt-3">
      <div class="card-body">
        <h6>Chercher un utilisateur</h6>
        <form action="{{ route('github.user', 'placeholder') }}" method="GET"
              onsubmit="this.action='/user/'+document.getElementById('uname').value">
          <div class="input-group">
            <input id="uname" class="form-control" placeholder="username...">
            <button class="btn btn-github" type="submit">Go</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Colonne dépôts --}}
  <div class="col-md-9">
    <h5 class="mb-3">Dépôts récents ({{ count($repos) }})</h5>
    @forelse($repos as $repo)
      <div class="card mb-3 repo-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <a href="{{ route('github.repo', [$user['login'], $repo['name']]) }}"
                 class="fw-bold fs-6">{{ $repo['name'] }}</a>
              @if($repo['private'])
                <span class="badge bg-secondary ms-1">Privé</span>
              @else
                <span class="badge bg-success ms-1">Public</span>
              @endif
              @if(!empty($repo['description']))
                <p class="text-muted small mt-1 mb-0">{{ $repo['description'] }}</p>
              @endif
            </div>
          </div>
          <div class="mt-2 small text-muted">
            @if($repo['language'])
              <span class="badge badge-lang me-2">{{ $repo['language'] }}</span>
            @endif
            <i class="fas fa-star me-1"></i>{{ $repo['stargazers_count'] }}
            <i class="fas fa-code-branch ms-2 me-1"></i>{{ $repo['forks_count'] }}
            <i class="fas fa-eye ms-2 me-1"></i>{{ $repo['watchers_count'] }}
          </div>
        </div>
      </div>
    @empty
      <div class="alert alert-secondary">Aucun dépôt trouvé.</div>
    @endforelse
  </div>
</div>
@endsection
