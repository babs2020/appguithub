<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class GithubService
{
    protected string $baseUrl;
    protected string $token;
    protected int $perPage;

    public function __construct()
    {
        $this->baseUrl = config('github.api_url');
        $this->token   = config('github.token');
        $this->perPage = config('github.per_page');
    }

    // ── Client HTTP configuré avec le token ────────────
    private function client()
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept'        => 'application/vnd.github.v3+json',
            'X-GitHub-Api-Version' => '2022-11-28',
        ])->timeout(10);
    }

    // ── Récupérer les infos d'un utilisateur ───────────
   public function getUser(string $username): array
{
    return Cache::remember(
        'github.user.' . $username,
        now()->addMinutes(30),   // cache 30 minutes
        fn() => $this->client()
            ->get("{$this->baseUrl}/users/{$username}")
            ->throw()   // lance une exception si erreur HTTP
            ->json()
    );
}

    // ── Récupérer les dépôts d'un utilisateur ──────────
    public function getUserRepos(string $username, int $page = 1): array
{
    $key = "github.repos.{$username}.page{$page}";
    return Cache::remember(
        $key,
        now()->addMinutes(15),
        fn() => $this->client()->get(
            "{$this->baseUrl}/users/{$username}/repos",
            ['sort' => 'updated', 'per_page' => $this->perPage, 'page' => $page]
        )->throw()->json()
    );
}


    // ── Récupérer un dépôt spécifique ──────────────────
    public function getRepo(string $owner, string $repo): array
    {
        $response = $this->client()
            ->get("{$this->baseUrl}/repos/{$owner}/{$repo}");

        if ($response->failed()) {
            throw new \Exception('Dépôt introuvable : ' . $repo);
        }

        return $response->json();
    }

    // ── Rechercher des dépôts par mot-clé ──────────────
    public function searchRepos(string $query, int $page = 1): array
    {
        $response = $this->client()->get(
            "{$this->baseUrl}/search/repositories",
            [
                'q'        => $query,
                'sort'     => 'stars',
                'order'    => 'desc',
                'per_page' => $this->perPage,
                'page'     => $page,
            ]
        );

        if ($response->failed()) {
            throw new \Exception('Erreur lors de la recherche.');
        }

        return $response->json();
    }

    // ── Récupérer les commits d'un dépôt ───────────────
    public function getCommits(string $owner, string $repo, int $limit = 5): array
    {
        $response = $this->client()->get(
            "{$this->baseUrl}/repos/{$owner}/{$repo}/commits",
            ['per_page' => $limit]
        );

        return $response->successful() ? $response->json() : [];
    }
}
