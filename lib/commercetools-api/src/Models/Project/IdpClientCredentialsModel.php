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
final class IdpClientCredentialsModel extends JsonObjectModel implements IdpClientCredentials
{
    public const DISCRIMINATOR_VALUE = '';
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
     * @psalm-var array<string, class-string<IdpClientCredentials> >
     *
     */
    private static $discriminatorClasses = [
       'client_secret_basic' => IdpClientSecretBasicModel::class,
       'client_secret_post' => IdpClientSecretPostModel::class,
    ];

    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $clientId = null,
        ?string $tokenEndpointAuthMethod = null
    ) {
        $this->clientId = $clientId;
        $this->tokenEndpointAuthMethod = $tokenEndpointAuthMethod;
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
     * @param ?string $clientId
     */
    public function setClientId(?string $clientId): void
    {
        $this->clientId = $clientId;
    }



    /**
     * @psalm-param stdClass|array<string, mixed> $value
     * @psalm-return class-string<IdpClientCredentials>
     */
    public static function resolveDiscriminatorClass($value): string
    {
        $fieldName = IdpClientCredentials::DISCRIMINATOR_FIELD;
        if (is_object($value) && isset($value->$fieldName)) {
            /** @psalm-var string $discriminatorValue */
            $discriminatorValue = $value->$fieldName;
            if (isset(self::$discriminatorClasses[$discriminatorValue])) {
                return self::$discriminatorClasses[$discriminatorValue];
            }
        }
        if (is_array($value) && isset($value[$fieldName])) {
            /** @psalm-var string $discriminatorValue */
            $discriminatorValue = $value[$fieldName];
            if (isset(self::$discriminatorClasses[$discriminatorValue])) {
                return self::$discriminatorClasses[$discriminatorValue];
            }
        }

        /** @psalm-var class-string<IdpClientCredentials> */
        $type = IdpClientCredentialsModel::class;
        return $type;
    }
}
