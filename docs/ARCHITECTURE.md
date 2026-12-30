# DevYear architecture notes

## Request flow

1. React calls the Laravel API with the single-owner bearer token.
2. Laravel validates input and checks the token middleware.
3. `GitHubService` fetches public repository metadata and commit pages from GitHub REST.
4. Repository and attributable commit records are upserted into MySQL.
5. `AnalyticsService` calculates monthly totals, active dates, language counts, and repository summaries from stored records.
6. `GeminiService` sends only the compact analytics payload to Gemini and expects JSON output.
7. React renders the dashboard and lets the owner export the currently loaded archive as JSON.

## Trust boundaries

- GitHub and Gemini credentials are backend-only secrets.
- The browser stores only the DevYear API bearer token for the single-owner MVP.
- Private repository data is excluded by default.
- AI output is untrusted generated text; it must be reviewed before publication.
- The app does not publish an unauthenticated public archive endpoint.

## Deliberate MVP trade-offs

The importer is bounded by configurable page limits. It focuses on public repositories and commit authorship that GitHub can explicitly associate with the connected account. It does not attempt to infer authorship for unlinked emails or measure engineering quality from commit volume.
