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

namespace RestCord\Logging;

use GuzzleHttp\MessageFormatter as GuzzleMessageFormatter;
use GuzzleHttp\MessageFormatterInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @author Aaron Scherer <aequasi@gmail.com>
 *
 * MessageFormatter Class
 *
 * Guzzle 8 made its MessageFormatter final, so this wraps it instead of extending it.
 */
class MessageFormatter implements MessageFormatterInterface
{
    /**
     * @var GuzzleMessageFormatter
     */
    private $formatter;

    /**
     * @var string
     */
    private $token;

    /**
     * MessageFormatter constructor.
     *
     * @param string $template
     * @param string $token
     */
    public function __construct($template, $token)
    {
        $this->formatter = new GuzzleMessageFormatter($template);
        $this->token     = $token;
    }

    /**
     * {@inheritdoc}
     */
    public function format(
        RequestInterface $request,
        ?ResponseInterface $response = null,
        ?\Throwable $error = null
    ): string {
        $template = $this->formatter->format($request, $response, $error);

        return str_replace($this->token, '<TOKEN>', $template);
    }
}
