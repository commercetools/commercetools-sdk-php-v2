<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface IdpClientCredentials extends JsonObject
{
    public const DISCRIMINATOR_FIELD = 'tokenEndpointAuthMethod';
    public const FIELD_TOKEN_ENDPOINT_AUTH_METHOD = 'tokenEndpointAuthMethod';
    public const FIELD_CLIENT_ID = 'clientId';

    /**
     * <p>Token endpoint authentication method. Must match the method configured for the application in the IdP.</p>
     *

     * @return null|string
     */
    public function getTokenEndpointAuthMethod();

    /**
     * <p>Client ID of the application in the IdP.</p>
     *

     * @return null|string
     */
    public function getClientId();

    /**
     * @param ?string $clientId
     */
    public function setClientId(?string $clientId): void;
}
