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

namespace RestCord;

use GuzzleHttp\Command\Result;

/**
 * Guzzle Command 2 requires the response transformer to return a ResultInterface.
 * This carries a mapped model (or list of models) through that contract so
 * OverriddenGuzzleClient can hand the model back to the caller, as before.
 */
final class MappedResult extends Result
{
    /**
     * @var mixed
     */
    private $value;

    /**
     * @param mixed $value
     */
    public function __construct($value)
    {
        parent::__construct([]);

        $this->value = $value;
    }

    /**
     * @return mixed
     */
    public function value()
    {
        return $this->value;
    }

    /**
     * @param mixed $result
     *
     * @return mixed
     */
    public static function unwrap($result)
    {
        return $result instanceof self ? $result->value() : $result;
    }
}
