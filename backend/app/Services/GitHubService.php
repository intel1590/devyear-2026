<?php

namespace App\Services;

use App\Models\Commit;
use App\Models\Repository;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GitHubService
{
    private function client()
    {
        $request = Http::acceptJson()->timeout(25)->withHeaders(['X-GitHub-Api-Version' => '2022-11-28']);
        if ($token = config('services.github.token')) $request = $request->withToken($token);
        return $request;
    }

    private function get(string $url, array $query = []): array
    {
        $response = $this->client()->get($url, $query);
        if ($response->failed()) throw new RuntimeException('GitHub API error '.$response->status().': '.$response->json('message', 'Request failed'));
        return $response->json() ?? [];
    }

    public function sync(string $username, int $year): array
    {
        $base = 'https://api.github.com';
        $profile = $this->get("$base/users/".rawurlencode($username));
        $page = 1; $repoCount = 0; $commitCount = 0; $from = "$year-01-01T00:00:00Z"; $to = ($year + 1)."-01-01T00:00:00Z";

        do {
            $repos = $this->get("$base/users/".rawurlencode($username).'/repos', ['type' => 'owner', 'sort' => 'pushed', 'per_page' => 100, 'page' => $page]);
            foreach ($repos as $repo) {
                if (!is_array($repo) || empty($repo['id'])) continue;
                // Keep the archive intentionally public: private repo metadata is never stored or sent to Gemini.
                if (($repo['private'] ?? false) && !config('devyear.github.include_private_repositories', false)) continue;
                $pushed = $repo['pushed_at'] ?? null;
                if ($pushed && $pushed < $from) continue;
                $record = Repository::updateOrCreate(['github_id' => $repo['id']], [
                    'name' => $repo['name'], 'full_name' => $repo['full_name'], 'description' => $repo['description'] ?? null,
                    'html_url' => $repo['html_url'], 'language' => $repo['language'] ?? null, 'stars' => $repo['stargazers_count'] ?? 0,
                    'forks' => $repo['forks_count'] ?? 0, 'is_fork' => $repo['fork'] ?? false, 'is_private' => $repo['private'] ?? false,
                    'created_at_github' => $repo['created_at'] ?? null, 'pushed_at_github' => $pushed,
                ]);
                $repoCount++;
                // Commit history is fetched only for repositories pushed during the selected year.
                $commitPage = 1;
                do {
                    $commits = $this->get("$base/repos/{$repo['full_name']}/commits", [
                        'author' => $username, 'since' => $from, 'until' => $to, 'per_page' => 100, 'page' => $commitPage,
                    ]);
                    foreach ($commits as $item) {
                        $authorLogin = data_get($item, 'author.login');
                        $commitData = $item['commit'] ?? [];
                        $date = data_get($commitData, 'author.date');
                        // Only count commits GitHub explicitly attributes to this account. Unlinked authors are excluded.
                        if (!$date || !$authorLogin || strcasecmp($authorLogin, $username) !== 0) continue;
                        Commit::updateOrCreate(['sha' => $item['sha']], [
                            'repository_id' => $record->id, 'message' => data_get($commitData, 'message'),
                            'author_login' => $authorLogin, 'author_name' => data_get($commitData, 'author.name'),
                            'committed_at' => $date, 'html_url' => $item['html_url'] ?? null,
                        ]);
                        $commitCount++;
                    }
                    $commitPage++;
                } while (count($commits) === 100 && $commitPage <= config('devyear.github.max_commit_pages_per_repository', 20));
            }
            $page++;
        } while (count($repos) === 100 && $page <= config('devyear.github.max_repository_pages', 10));

        return ['profile' => ['login' => $profile['login'], 'name' => $profile['name'] ?? null, 'avatar_url' => $profile['avatar_url'] ?? null, 'html_url' => $profile['html_url']], 'repositories_synced' => $repoCount, 'commits_synced' => $commitCount, 'year' => $year];
    }
}
