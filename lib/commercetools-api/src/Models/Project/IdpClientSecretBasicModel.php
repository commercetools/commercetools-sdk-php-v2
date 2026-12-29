<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class IdpClientSecretBasicModel extends JsonObjectModel implements IdpClientSecretBasic
{
    public const DISCRIMINATOR_VALUE = 'client_secret_basic';
    /**
     *
     * @var ?string
     */
    protected $tokenEndpointAuthMethod;

    /**
     *
     * @var ?string
     */
    protected $clientId;

    /**
     *
     * @var ?string
     */
    protected $clientSecret;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $clientId = null,
        ?string $clientSecret = null,
        ?string $tokenEndpointAuthMethod = null
    ) {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->tokenEndpointAuthMethod = $tokenEndpointAuthMethod ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     * <p>Token endpoint authentication method. Must match the method configured for the application in the IdP.</p>
     *
     *
     * @return null|string
     */
    public function getTokenEndpointAuthMethod()
    {
        if (is_null($this->tokenEndpointAuthMethod)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_TOKEN_ENDPOINT_AUTH_METHOD);
            if (is_null($data)) {
                return null;
            }
            $this->tokenEndpointAuthMethod = (string) $data;
        }

        return $this->tokenEndpointAuthMethod;
    }

    /**
     * <p>Client ID of the application in the IdP.</p>
     *
     *
     * @return null|string
     */
    public function getClientId()
    {
        if (is_null($this->clientId)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_CLIENT_ID);
            if (is_null($data)) {
                return null;
            }
            $this->clientId = (string) $data;
        }

        return $this->clientId;
    }

    /**
     * <p>Client secret of the application in the IdP.</p>
     *
     *
     * @return null|string
     */
    public function getClientSecret()
    {
        if (is_null($this->clientSecret)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_CLIENT_SECRET);
            if (is_null($data)) {
                return null;
            }
            $this->clientSecret = (string) $data;
        }

        return $this->clientSecret;
    }


    /**
     * @param ?string $clientId
     */
    public function setClientId(?string $clientId): void
    {
        $this->clientId = $clientId;
    }

    /**
     * @param ?string $clientSecret
     */
    public function setClientSecret(?string $clientSecret): void
    {
        $this->clientSecret = $clientSecret;
    }
}
