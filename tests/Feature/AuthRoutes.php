<?php

declare(strict_types=1);

it('leaves a2a routes open when A2A auth is disabled', function (): void {
    $this->jsonRpc('SendMessage', [
        'message' => [
            'messageId' => 'auth-off-rpc',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ])->assertOk();

    $this->a2aHttp('POST', '/message:send', json_encode([
        'message' => [
            'messageId' => 'auth-off-http',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ], JSON_THROW_ON_ERROR))->assertOk();

    $this->a2aHttp('GET', '/tasks')->assertOk();
    $this->a2aHttp('GET', '/extendedAgentCard')->assertOk();
    $this->get('/.well-known/agent-card.json')->assertOk();
});

it('leaves a2a routes open for an invalid bearer token when A2A auth is disabled', function (): void {
    $invalid = ['Authorization' => 'Bearer invalid-token-123'];

    $this->jsonRpc('SendMessage', [
        'message' => [
            'messageId' => 'auth-off-rpc-invalid',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ], 1, $invalid)->assertOk();

    $this->a2aHttp('POST', '/message:send', json_encode([
        'message' => [
            'messageId' => 'auth-off-http-invalid',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ], JSON_THROW_ON_ERROR), $invalid)->assertOk();

    $this->a2aHttp('GET', '/tasks', headers: $invalid)->assertOk();
    $this->a2aHttp('GET', '/extendedAgentCard', headers: $invalid)->assertOk();
});
