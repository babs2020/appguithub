<?php

use App\Http\Controllers\GithubController;
use Illuminate\Support\Facades\Route;

// Page d'accueil — profil par défaut
Route::get('/', [GithubController::class, 'index'])->name('github.index');

// Recherche de dépôts
Route::get('/search', [GithubController::class, 'search'])->name('github.search');

// Profil d'un utilisateur GitHub
Route::get('/user/{username}', [GithubController::class, 'showUser'])->name('github.user');

// Détail d'un dépôt
Route::get('/repo/{owner}/{repo}', [GithubController::class, 'showRepo'])->name('github.repo');
