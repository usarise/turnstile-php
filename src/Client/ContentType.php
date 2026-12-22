<?php

declare(strict_types=1);

namespace Turnstile\Client;

/**
 * @api
 */
enum ContentType: string {
    case FormUrlencoded = 'application/x-www-form-urlencoded';

    case Json = 'application/json';
}
