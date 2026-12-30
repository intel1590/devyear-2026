<?php

return [
    'api_token' => env('DEVYEAR_API_TOKEN'),
    'github' => [
        'max_repository_pages' => (int) env('GITHUB_MAX_REPOSITORY_PAGES', 10),
        'max_commit_pages_per_repository' => (int) env('GITHUB_MAX_COMMIT_PAGES', 20),
        // Private repositories are deliberately excluded from this public yearbook.
        'include_private_repositories' => false,
    ],
];
