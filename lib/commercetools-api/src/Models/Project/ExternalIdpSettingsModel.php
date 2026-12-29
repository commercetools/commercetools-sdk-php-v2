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
final class ExternalIdpSettingsModel extends JsonObjectModel implements ExternalIdpSettings
{
    /**
     *
     * @var ?string
     */
    protected $discoveryUrl;

    /**
     *
     * @var ?array
     */
    protected $allowedAudiences;

    /**
     *
     * @var ?IdpClientCredentials
     */
    protected $clientAuthentication;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $discoveryUrl = null,
        ?array $allowedAudiences = null,
        ?IdpClientCredentials $clientAuthentication = null
    ) {
        $this->discoveryUrl = $discoveryUrl;
        $this->allowedAudiences = $allowedAudiences;
        $this->clientAuthentication = $clientAuthentication;
    }

    /**
     * <p>URL of the OpenID Connect discovery document of the IdP.</p>
     *
     *
     * @return null|string
     */
    public function getDiscoveryUrl()
    {
        if (is_null($this->discoveryUrl)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_DISCOVERY_URL);
            if (is_null($data)) {
                return null;
            }
            $this->discoveryUrl = (string) $data;
        }

        return $this->discoveryUrl;
    }

    /**
     * <p>Client IDs of the applications in the IdP that ID tokens are generated for. Used during ID token exchange.</p>
     *
     *
     * @return null|array
     */
    public function getAllowedAudiences()
    {
        if (is_null($this->allowedAudiences)) {
            /** @psalm-var ?list<mixed> $data */
            $data = $this->raw(self::FIELD_ALLOWED_AUDIENCES);
            if (is_null($data)) {
                return null;
            }
            $this->allowedAudiences = $data;
        }

        return $this->allowedAudiences;
    }

    /**
     * <p>Credentials that commercetools uses to connect to the IdP and fetch the identity of the Customer.</p>
     *
     *
     * @return null|IdpClientCredentials
     */
    public function getClientAuthentication()
    {
        if (is_null($this->clientAuthentication)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_CLIENT_AUTHENTICATION);
            if (is_null($data)) {
                return null;
            }
            $className = IdpClientCredentialsModel::resolveDiscriminatorClass($data);
            $this->clientAuthentication = $className::of($data);
        }

        return $this->clientAuthentication;
    }


    /**
     * @param ?string $discoveryUrl
     */
    public function setDiscoveryUrl(?string $discoveryUrl): void
    {
        $this->discoveryUrl = $discoveryUrl;
    }

    /**
     * @param ?array $allowedAudiences
     */
    public function setAllowedAudiences(?array $allowedAudiences): void
    {
        $this->allowedAudiences = $allowedAudiences;
    }

    /**
     * @param ?IdpClientCredentials $clientAuthentication
     */
    public function setClientAuthentication(?IdpClientCredentials $clientAuthentication): void
    {
        $this->clientAuthentication = $clientAuthentication;
    }
}
