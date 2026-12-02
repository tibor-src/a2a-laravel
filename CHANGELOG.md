# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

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
