<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<IdpClientCredentials>
 */
final class IdpClientCredentialsBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $clientId;

    /**
     * <p>Client ID of the application in the IdP.</p>
     *

     * @return null|string
     */
    public function getClientId()
    {
        return $this->clientId;
    }

    /**
     * @param ?string $clientId
     * @return $this
     */
    public function withClientId(?string $clientId)
    {
        $this->clientId = $clientId;

        return $this;
    }


    public function build(): IdpClientCredentials
    {
        return new IdpClientCredentialsModel(
            $this->clientId
        );
    }

    public static function of(): IdpClientCredentialsBuilder
    {
        return new self();
    }
}
