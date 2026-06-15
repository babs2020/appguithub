@extends('layouts.app')
@section('title', 'Erreur')
@section('content')
<div class="text-center py-5">
  <i class="fas fa-triangle-exclamation fa-4x text-warning mb-3"></i>
  <h4>Une erreur est survenue</h4>
  <p class="text-muted">{{ $message }}</p>
  <a href="{{ route('github.index') }}" class="btn btn-github">Retour à l'accueil</a>
</div>
@endsection
