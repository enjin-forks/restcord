<?php

/*
 * Copyright 2017 Aaron Scherer
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE
 *
 * @package     restcord/restcord
 * @copyright   Aaron Scherer 2017
 * @license     MIT
 */

namespace RestCord\Tests;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RestCord\DiscordClient;
use RestCord\Logging\MessageFormatter;
use RestCord\Model\Invite\Invite;

class ResponseMappingTest extends TestCase
{
    private const INVITE_JSON = '{"code":"abc","guild":{"id":"123","name":"Guild"},"channel":{"id":"456","name":"general","type":0}}';

    public function testMappedModelIsReturnedForSyncCalls()
    {
        $invite = $this->client(new Response(200, [], self::INVITE_JSON))
            ->invite
            ->getInvite(['invite.code' => 'abc']);

        $this->assertInstanceOf(Invite::class, $invite);
        $this->assertSame('123', $invite->guild['id']);
    }

    public function testMappedModelIsReturnedForAsyncCalls()
    {
        $invite = $this->client(new Response(200, [], self::INVITE_JSON))
            ->invite
            ->getInviteAsync(['invite.code' => 'abc'])
            ->wait();

        $this->assertInstanceOf(Invite::class, $invite);
        $this->assertSame('123', $invite->guild['id']);
    }

    public function testErrorResponseKeepsTheStatusCodeOnThePreviousException()
    {
        try {
            $this->client(new Response(404, [], '{"message":"Unknown Invite"}'), false)
                ->invite
                ->getInvite(['invite.code' => 'missing']);
            $this->fail('Expected an exception');
        } catch (\Exception $e) {
            $this->assertSame(404, $e->getPrevious()->getCode());
        }
    }

    public function testMessageFormatterRedactsTheToken()
    {
        $formatter = new MessageFormatter('{url} {request}', 'secret-token');
        $request   = new Request('GET', 'https://discord.com/api/invites/abc', ['Authorization' => 'Bot secret-token']);

        $line = $formatter->format($request);

        $this->assertStringNotContainsString('secret-token', $line);
        $this->assertStringContainsString('<TOKEN>', $line);
    }

    private function client(Response $response, bool $httpErrors = true): DiscordClient
    {
        return new DiscordClient([
            'token'         => 'fake-token',
            'guzzleOptions' => [
                'handler'     => HandlerStack::create(new MockHandler([$response])),
                'http_errors' => $httpErrors,
            ],
        ]);
    }
}
