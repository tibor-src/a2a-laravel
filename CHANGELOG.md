# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [0.1.3] - 2026-12-28

### Changed
- Verified against [`laravel/ai`](https://github.com/laravel/ai) **v1.7.0** (released 2026-12-18). Composer constraint stays `^1.4`; the lockfile pins 1.7.0.
- Composer updates within existing semver constraints.

### Notes
- A2A specification remains **v1.0.1** (protocol `1.0`). `v1.1.0-rc` is not a stable release and was not implemented.
- laravel/ai 1.7.0 adds Bedrock conversation cache points, agent-guidance docs, store-fake file-id matching, isolated sub-agent conversations, unescaped Unicode in conversation JSON, queued remote-audio transcription, Responses finish-reason mapping, and Laravel Cloud embeddings/decisions. Streamed-step raw provider usage was added then reverted. `Agent`, `Tool`, stream events, and message contracts used by this package did not change. Serving a Laravel AI agent over A2A, mapping `image/*`/`audio/*` file parts, and exposing a remote A2A agent as a `Tool` needed no code port.
- Optional [`laravel/mcp`](https://github.com/laravel/mcp) remains **v1.4.0** and is still only a Composer suggestion. This package does not depend on MCP.

## [0.1.2] - 2026-12-14

### Added
- Map A2A `audio/*` file parts onto `Laravel\Ai\Files\Base64Audio` when serving a Laravel AI agent. Matches laravel/ai 1.6.0 audio attachments on the OpenAI-compatible driver, and the agent card already advertising `audio/mpeg` as an input mode.

### Changed
- Verified against [`laravel/ai`](https://github.com/laravel/ai) **v1.6.0** (released 2026-12-08). Composer constraint stays `^1.4`; the lockfile pins 1.6.0.
- Composer updates within existing semver constraints.

### Notes
- A2A specification remains **v1.0.1** (protocol `1.0`). `v1.1.0-rc` is not a stable release and was not implemented.
- laravel/ai 1.5.0 and 1.6.0 add Open Responses and Laravel Cloud providers plus gateway/stream fixes. `Agent`, `Tool`, stream events, and message contracts used by this package did not change.
- Optional [`laravel/mcp`](https://github.com/laravel/mcp) **v1.4.0** (2026-12-10) is still only a Composer suggestion. This package does not depend on MCP; Skill::make() and embedded resources there do not affect the A2A bridge.

## [0.1.1] - 2026-12-02

### Added
- PHP 8.6 as a required GitHub Actions version for Formats, Tests, and the official A2A TCK (no allow-failure). PHP 8.5 remains supported; the Composer constraint stays `^8.5.0`.
- Pest mutation testing (`pestphp/pest-plugin-mutate`) on covered source, with a Formats CI job (PHP 8.5) and `composer test:mutate`. Local score was ~56%; the CI floor stays 50% (`--everything --covered-only`).
- Automatic `AuthenticateA2A` middleware on A2A RPC routes when `A2A_AUTH=true` / `a2a.auth.enabled` is true. `/.well-known/agent-card.json` stays public. Closes #4.

### Changed
- Require `tibor-src/a2a-php` `^0.1.1` (Packagist). Dropped the GitHub VCS repository entry now that the core SDK is published.
- Development dependency `guzzlehttp/guzzle` from `^7.9` to `^8.6` (require-dev only). Dependabot PR #5 was already green on Formats, Tests, and TCK.
- GitHub Actions: `astral-sh/setup-uv` v6 → v7, `actions/setup-python` v5 → v7.
- Composer updates within existing semver constraints (Laravel AI SDK, Larastan, Pint, PHPStan, Rector, Pest plugins, Testbench, and other direct/transitive stables).
- Rector: dropped deprecated `earlyReturn` prepared set.
- PHPStan/Larastan stays at level max. The test-path `ignoreErrors` list was re-audited with ignores stripped (162 test-only findings); every identifier still fires, so none were removed and no baseline was added.

### Notes
- A2A specification remains **v1.0.1** (protocol `1.0`). Latest stable GitHub Release of `a2aproject/A2A` is still v1.0.1 (28 May 2026). The `v1.1.0-rc` tag is not a stable release and was not implemented.
- This package is not on Packagist yet. T submits the first listing after the `v0.1.1` tag.

## [0.1.0] - 2026-11-20

### Added
- First public release of the A2A Laravel package on `tibor-src/a2a-php` ^0.1.0, targeting A2A specification **v1.0.1** (protocol version `1.0`).
- Service provider auto-discovery, config, `A2A` facade, and `Route::a2a()` for JSON-RPC, HTTP+JSON, SSE, and `/.well-known/agent-card.json`.
- Laravel AI SDK bridge: serve a `Laravel\Ai\Contracts\Agent` over A2A, and call a remote A2A agent as a `Laravel\Ai\Contracts\Tool`.
- Eloquent, cache, file, and in-memory task stores; queued execution; push notification jobs with retry; Sanctum/Passport bearer auth mapping.
- `A2A::fake()`, Pest tests, and an official TCK job against a Testbench workbench (sync and queued).
