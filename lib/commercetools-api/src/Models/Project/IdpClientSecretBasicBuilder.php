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
 * @implements Builder<IdpClientSecretBasic>
 */
final class IdpClientSecretBasicBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $clientId;

    /**

     * @var ?string
     */
    private $clientSecret;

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
     * <p>Client secret of the application in the IdP.</p>
     *

     * @return null|string
     */
    public function getClientSecret()
    {
        return $this->clientSecret;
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

    /**
     * @param ?string $clientSecret
     * @return $this
     */
    public function withClientSecret(?string $clientSecret)
    {
        $this->clientSecret = $clientSecret;

        return $this;
    }


    public function build(): IdpClientSecretBasic
    {
        return new IdpClientSecretBasicModel(
            $this->clientId,
            $this->clientSecret
        );
    }

    public static function of(): IdpClientSecretBasicBuilder
    {
        return new self();
    }
}
