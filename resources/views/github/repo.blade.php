@extends('layouts.app')
@section('title', $repository['full_name'])

@section('content')
<div class="mb-3">
  <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
    <i class="fas fa-arrow-left me-1"></i>Retour
  </a>
</div>

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">
      <i class="fas fa-book me-2"></i>{{ $repository['full_name'] }}
    </h5>
    <a href="{{ $repository['html_url'] }}" target="_blank" class="btn btn-github btn-sm">
      <i class="fab fa-github me-1"></i>Ouvrir sur GitHub
    </a>
  </div>
  <div class="card-body">
    <p>{{ $repository['description'] ?? 'Pas de description.' }}</p>
    <div class="row">
      <div class="col-md-3 text-center border-end" style="border-color:#30363d">
        <div class="fs-4 fw-bold text-warning">{{ $repository['stargazers_count'] }}</div>
        <div class="text-muted small"><i class="fas fa-star me-1"></i>Stars</div>
      </div>
      <div class="col-md-3 text-center border-end" style="border-color:#30363d">
        <div class="fs-4 fw-bold text-info">{{ $repository['forks_count'] }}</div>
        <div class="text-muted small"><i class="fas fa-code-branch me-1"></i>Forks</div>
      </div>
      <div class="col-md-3 text-center border-end" style="border-color:#30363d">
        <div class="fs-4 fw-bold text-danger">{{ $repository['open_issues_count'] }}</div>
        <div class="text-muted small"><i class="fas fa-circle-dot me-1"></i>Issues</div>
      </div>
      <div class="col-md-3 text-center">
        <div class="fs-4 fw-bold">{{ $repository['watchers_count'] }}</div>
        <div class="text-muted small"><i class="fas fa-eye me-1"></i>Watchers</div>
      </div>
    </div>
    <hr style="border-color:#30363d">
    <div class="row">
      @if($repository['language'])
        <div class="col-auto"><span class="badge badge-lang">{{ $repository['language'] }}</span></div>
      @endif
      @if($repository['license'])
        <div class="col-auto text-muted small"><i class="fas fa-scale-balanced me-1"></i>{{ $repository['license']['name'] }}</div>
      @endif
      <div class="col-auto text-muted small">
        <i class="fas fa-calendar me-1"></i>
        Créé le {{ \Carbon\Carbon::parse($repository['created_at'])->format('d/m/Y') }}
      </div>
    </div>
  </div>
</div>

{{-- Derniers commits --}}
@if(count($commits))
<div class="card">
  <div class="card-header"><h6 class="mb-0"><i class="fas fa-code-commit me-2"></i>Derniers commits</h6></div>
  <ul class="list-group list-group-flush">
    @foreach($commits as $commit)
    <li class="list-group-item" style="background:#161b22; color:#e6edf3; border-color:#30363d">
      <div class="d-flex justify-content-between">
        <div>
          <strong class="small">{{ Str::limit($commit['commit']['message'], 80) }}</strong>
          <div class="text   -muted small">{{ $commit['commit']['author']['name'] }}</div>
        </div>
        <small class="text-muted">
          {{ \Carbon\Carbon::parse($commit['commit']['author']['date'])->diffForHumans() }}
        </small>
      </div>
    </li>
    @endforeach
  </ul>
</div>
@endif
@endsection
