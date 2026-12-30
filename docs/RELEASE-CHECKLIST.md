# Release checklist

## Data correctness
- [ ] Confirm the GitHub username is correct.
- [ ] Review the repository list and ensure no private/client repositories appear.
- [ ] Check sample commit attribution and dates.
- [ ] Document missing or unlinked commit authors.
- [ ] Add personal milestones manually and fact-check dates.

## Security
- [ ] No `.env`, PAT, Gemini key, or DevYear token is tracked by Git.
- [ ] Private repository import remains disabled.
- [ ] Production uses HTTPS and `APP_DEBUG=false`.
- [ ] CORS is limited to the deployed frontend.
- [ ] Single-owner API is not exposed as a public multi-user API.

## Product quality
- [ ] Test desktop and mobile layouts.
- [ ] Test empty, loading, error, and populated states.
- [ ] Test JSON archive export.
- [ ] Generate and fact-check the Gemini review.
- [ ] Add README screenshots and a short demo recording.
- [ ] Include repository and deployed/demo links in the DEV submission.
