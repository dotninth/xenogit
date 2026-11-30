# Xenogit to-do list

## Backlog

- [ ] Let users select files
- [ ] Let users edit the default prompt

## [v3.0.0]

- [ ] Explain what to do when there are no staged changes, credentials are missing or rejected, the provider rate-limits or times out, or the model returns nothing. Exit with a nonzero status on failure. Don't resend the diff without telling the user
- [ ] Add `xenogit draft` to draft a commit message from the staged diff without making a commit. Print only the message to stdout. Send errors to stderr
- [ ] Read `.xenogitignore` in `draft`, `commit`, and `squash`. Leave matching paths out of the diff Xenogit sends. Don't change what Git commits. Tell users when the draft covers only part of the diff. If no diff remains, skip the request
- [ ] Give `xenogit commit` four choices: Commit, Edit, Regenerate, and Cancel. List the staged files Xenogit will send before it contacts the provider. If the staged diff changes before the commit, require a new draft
- [ ] Store settings in a user config directory so they don't depend on where Xenogit is installed. Document how to move settings from the `.env` next to the executable. Keep `API_KEY` working. CLI flags override saved defaults, which override model defaults. Let users turn off thinking only if their model supports it
- [ ] Add `xenogit squash <base>` to replace the current branch's commits since its merge base with `<base>` with one commit. The base can be `main`, `master`, or another ref. Require a clean working tree and draft the message from the net diff. Let the user edit the message or cancel before rewriting history. Keep the branch's final file contents and don't push automatically
- [ ] Add at least one provider besides Gemini for every command that uses a model. Keep Gemini as the default. Let users choose and save a provider and model. Use the selected provider's credentials and validate options against the selected provider and model
- [ ] Add `xenogit changelog <from>..<to>` to draft a general changelog for a Git revision range. Include changes developers need to know about, such as refactors, dependency updates, and build changes. Add `--user-facing` for release notes that cover features, fixes, breaking changes, and any migration steps users need to take. Print either version as Markdown to stdout. Don't edit files

## [v2.3.1]

- [x] Increase the HTTP request timeout

## [v2.3.0]

- [x] Standardize the commit message format without using Conventional Commits
- [x] Add Gemini 2.5 Flash and Pro
- [x] Remove Gemini 2.0 Flash Thinking and Gemini 2.0 Pro

## [v2.2.0]

- [x] Research and develop an alternative to Conventional Commits

## [v2.1.0]

- [x] Add Gemini 2.0 Flash Thinking for large or complex diffs

## [v2.0.0]

- [x] Switch from OpenAI models to Google's Gemini 2.0 Flash
- [x] Update prompts to use Laravel Prompts

## Considered but not pursued

- Switch from PHP to Zig or Go
- Accept all `git commit` flags
