<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Client\Resource;

use Commercetools\Api\Models\Extension\ExtensionDraft;
use Commercetools\Client\ApiResource;
use GuzzleHttp\ClientInterface;
use Psr\Http\Message\UploadedFileInterface;

/**
 * @psalm-suppress PropertyNotSetInConstructor
 */
class ResourceByProjectKeyExtensionsValidate extends ApiResource
{
    /**
     * @psalm-param array<string, string> $args
     */
    public function __construct(array $args = [], ?ClientInterface $client = null)
    {
        parent::__construct('/{projectKey}/extensions/validate', $args, $client);
    }

    /**
     * @psalm-param ?ExtensionDraft $body
     * @psalm-param array<string, scalar|scalar[]> $headers
     */
    public function post(?ExtensionDraft $body = null, array $headers = []): ByProjectKeyExtensionsValidatePost
    {
        $args = $this->getArgs();

        return new ByProjectKeyExtensionsValidatePost($args['projectKey'], $body, $headers, $this->getClient());
    }
}
