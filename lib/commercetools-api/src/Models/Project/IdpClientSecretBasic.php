<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface IdpClientSecretBasic extends IdpClientCredentials
{
    public const FIELD_CLIENT_SECRET = 'clientSecret';

    /**
     * <p>Client secret of the application in the IdP.</p>
     *

     * @return null|string
     */
    public function getClientSecret();

    /**
     * @param ?string $clientSecret
     */
    public function setClientSecret(?string $clientSecret): void;
}
