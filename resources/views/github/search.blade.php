@extends('layouts.app')
@section('title', 'Recherche — GitHub Explorer')

@section('content')
<h4>
  @if($query) Résultats pour : <em>{{ $query }}</em>
  @else Rechercher un dépôt GitHub @endif
</h4>

@if($query && isset($results['items']))
  <p class="text-muted">{{ number_format($results['total_count']) }} dépôts trouvés</p>
  @forelse($results['items'] as $repo)
  <div class="card mb-3 repo-card">
    <div class="card-body">
      <h6>
        <a href="{{ route('github.repo', [$repo['owner']['login'], $repo['name']]) }}">
          {{ $repo['full_name'] }}
        </a>
      </h6>
      <p class="text-muted small mb-1">{{ $repo['description'] ?? '' }}</p>
      <div class="small text-muted">
        @if($repo['language'])
          <span class="badge badge-lang me-2">{{ $repo['language'] }}</span>
        @endif
        <i class="fas fa-star me-1"></i>{{ number_format($repo['stargazers_count']) }}
        <i class="fas fa-code-branch ms-2 me-1"></i>{{ $repo['forks_count'] }}
      </div>
    </div>
  </div>
  @empty
    <div class="alert alert-secondary">Aucun dépôt trouvé pour "{{ $query }}".</div>
  @endforelse
@endif
@endsection
