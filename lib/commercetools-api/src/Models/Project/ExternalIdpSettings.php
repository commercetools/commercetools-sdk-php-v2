<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface ExternalIdpSettings extends JsonObject
{
    public const FIELD_DISCOVERY_URL = 'discoveryUrl';
    public const FIELD_ALLOWED_AUDIENCES = 'allowedAudiences';
    public const FIELD_CLIENT_AUTHENTICATION = 'clientAuthentication';

    /**
     * <p>URL of the OpenID Connect discovery document of the IdP.</p>
     *

     * @return null|string
     */
    public function getDiscoveryUrl();

    /**
     * <p>Client IDs of the applications in the IdP that ID tokens are generated for. Used during ID token exchange.</p>
     *

     * @return null|array
     */
    public function getAllowedAudiences();

    /**
     * <p>Credentials that commercetools uses to connect to the IdP and fetch the identity of the Customer.</p>
     *

     * @return null|IdpClientCredentials
     */
    public function getClientAuthentication();

    /**
     * @param ?string $discoveryUrl
     */
    public function setDiscoveryUrl(?string $discoveryUrl): void;

    /**
     * @param ?array $allowedAudiences
     */
    public function setAllowedAudiences(?array $allowedAudiences): void;

    /**
     * @param ?IdpClientCredentials $clientAuthentication
     */
    public function setClientAuthentication(?IdpClientCredentials $clientAuthentication): void;
}
