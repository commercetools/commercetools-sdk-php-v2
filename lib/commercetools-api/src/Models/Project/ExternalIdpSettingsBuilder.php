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
 * @implements Builder<ExternalIdpSettings>
 */
final class ExternalIdpSettingsBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $discoveryUrl;

    /**

     * @var ?array
     */
    private $allowedAudiences;

    /**

     * @var null|IdpClientCredentials|IdpClientCredentialsBuilder
     */
    private $clientAuthentication;

    /**
     * <p>URL of the OpenID Connect discovery document of the IdP.</p>
     *

     * @return null|string
     */
    public function getDiscoveryUrl()
    {
        return $this->discoveryUrl;
    }

    /**
     * <p>Client IDs of the applications in the IdP that ID tokens are generated for. Used during ID token exchange.</p>
     *

     * @return null|array
     */
    public function getAllowedAudiences()
    {
        return $this->allowedAudiences;
    }

    /**
     * <p>Credentials that commercetools uses to connect to the IdP and fetch the identity of the Customer.</p>
     *

     * @return null|IdpClientCredentials
     */
    public function getClientAuthentication()
    {
        return $this->clientAuthentication instanceof IdpClientCredentialsBuilder ? $this->clientAuthentication->build() : $this->clientAuthentication;
    }

    /**
     * @param ?string $discoveryUrl
     * @return $this
     */
    public function withDiscoveryUrl(?string $discoveryUrl)
    {
        $this->discoveryUrl = $discoveryUrl;

        return $this;
    }

    /**
     * @param ?array $allowedAudiences
     * @return $this
     */
    public function withAllowedAudiences(?array $allowedAudiences)
    {
        $this->allowedAudiences = $allowedAudiences;

        return $this;
    }

    /**
     * @param ?IdpClientCredentials $clientAuthentication
     * @return $this
     */
    public function withClientAuthentication(?IdpClientCredentials $clientAuthentication)
    {
        $this->clientAuthentication = $clientAuthentication;

        return $this;
    }

    /**
     * @deprecated use withClientAuthentication() instead
     * @return $this
     */
    public function withClientAuthenticationBuilder(?IdpClientCredentialsBuilder $clientAuthentication)
    {
        $this->clientAuthentication = $clientAuthentication;

        return $this;
    }

    public function build(): ExternalIdpSettings
    {
        return new ExternalIdpSettingsModel(
            $this->discoveryUrl,
            $this->allowedAudiences,
            $this->clientAuthentication instanceof IdpClientCredentialsBuilder ? $this->clientAuthentication->build() : $this->clientAuthentication
        );
    }

    public static function of(): ExternalIdpSettingsBuilder
    {
        return new self();
    }
}
