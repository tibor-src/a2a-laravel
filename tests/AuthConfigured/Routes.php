<?php

declare(strict_types=1);

it('keeps the public agent card open when AuthenticateA2A is already in a2a.middleware', function (): void {
    $this->get('/.well-known/agent-card.json')->assertOk();
    $this->a2aHttp('GET', '/tasks')->assertUnauthorized();
    $this->jsonRpc('SendMessage', [
        'message' => [
            'messageId' => 'auth-mw-rpc',
            'role' => 'ROLE_USER',
            'parts' => [['text' => 'hello']],
        ],
    ])->assertUnauthorized();
});
