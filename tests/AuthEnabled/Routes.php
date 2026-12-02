<?php

declare(strict_types=1);

use Tests\Doubles\AuthUser;

it('rejects json-rpc SendMessage without a token when A2A auth is enabled', function (): void {
    $this->jsonRpc('SendMessage', [
        'message' => [
            'messageId' => 'auth-on-rpc',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ])->assertUnauthorized();
});

it('rejects json-rpc SendMessage with an invalid bearer token when A2A auth is enabled', function (): void {
    $this->jsonRpc('SendMessage', [
        'message' => [
            'messageId' => 'auth-on-rpc-invalid',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ], 1, ['Authorization' => 'Bearer invalid-token-123'])->assertUnauthorized();
});

it('rejects http+json message send without a token when A2A auth is enabled', function (): void {
    $this->a2aHttp('POST', '/message:send', json_encode([
        'message' => [
            'messageId' => 'auth-on-http',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ], JSON_THROW_ON_ERROR))->assertUnauthorized();
});

it('rejects http+json message send with an invalid bearer token when A2A auth is enabled', function (): void {
    $this->a2aHttp('POST', '/message:send', json_encode([
        'message' => [
            'messageId' => 'auth-on-http-invalid',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ], JSON_THROW_ON_ERROR), ['Authorization' => 'Bearer invalid-token-123'])->assertUnauthorized();
});

it('rejects tasks and extended agent card without a token when A2A auth is enabled', function (): void {
    $this->a2aHttp('GET', '/tasks')->assertUnauthorized();
    $this->a2aHttp('GET', '/extendedAgentCard')->assertUnauthorized();
});

it('rejects tasks and extended agent card with an invalid bearer token when A2A auth is enabled', function (): void {
    $invalid = ['Authorization' => 'Bearer invalid-token-123'];

    $this->a2aHttp('GET', '/tasks', headers: $invalid)->assertUnauthorized();
    $this->a2aHttp('GET', '/extendedAgentCard', headers: $invalid)->assertUnauthorized();
});

it('keeps the public agent card reachable without a token when A2A auth is enabled', function (): void {
    $card = $this->get('/.well-known/agent-card.json')
        ->assertOk()
        ->json();

    expect($card['name'])->toBe('Laravel A2A Agent')
        ->and($card['securitySchemes'])->toHaveKey('bearer');
});

it('keeps the public agent card reachable with an invalid bearer token when A2A auth is enabled', function (): void {
    $this->call('GET', '/.well-known/agent-card.json', [], [], [], [
        'HTTP_AUTHORIZATION' => 'Bearer invalid-token-123',
    ])->assertOk()->assertJsonPath('name', 'Laravel A2A Agent');
});

it('allows authenticated requests on a2a routes when A2A auth is enabled', function (): void {
    $this->be(new AuthUser, 'web');

    $this->jsonRpc('SendMessage', [
        'message' => [
            'messageId' => 'auth-on-ok-rpc',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ])->assertOk();

    $this->a2aHttp('GET', '/tasks')->assertOk();
    $this->a2aHttp('GET', '/extendedAgentCard')->assertOk();
});
