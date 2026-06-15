<?php

namespace App\Http\Controllers;

use App\Services\GithubService;
use Illuminate\Http\Request;

class GithubController extends Controller
{
    public function __construct(
        protected GithubService $github
    ) {}

    // ── Page d'accueil : profil utilisateur par défaut ─
    public function index()
    {
        try {
            $username = config('github.default_user');
            $user  = $this->github->getUser($username);
            $repos = $this->github->getUserRepos($username);

            return view('github.index', compact('user', 'repos'));

        } catch (\Exception $e) {
            return view('github.error', [
                'message' => $e->getMessage()
            ]);
        }
    }

    // ── Afficher le profil d'un utilisateur ────────────
    public function showUser(string $username)
    {
        try {
            $user  = $this->github->getUser($username);
            $repos = $this->github->getUserRepos($username);

            return view('github.index', compact('user', 'repos'));

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // ── Détail d'un dépôt ──────────────────────────────
    public function showRepo(string $owner, string $repo)
    {
        try {
            $repository = $this->github->getRepo($owner, $repo);
            $commits    = $this->github->getCommits($owner, $repo);

            return view('github.repo', compact('repository', 'commits'));

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // ── Recherche de dépôts ────────────────────────────
    public function search(Request $request)
    {
        $query   = $request->input('q', '');
        $results = [];

        if ($query) {
            try {
                $results = $this->github->searchRepos($query);
            } catch (\Exception $e) {
                return back()->withErrors(['error' => $e->getMessage()]);
            }
        }

        return view('github.search', compact('query', 'results'));
    }
}
