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
class ResourceByProjectKeyExtensions extends ApiResource
{
    /**
     * @psalm-param array<string, string> $args
     */
    public function __construct(array $args = [], ?ClientInterface $client = null)
    {
        parent::__construct('/{projectKey}/extensions', $args, $client);
    }

    /**
     */
    public function validate(): ResourceByProjectKeyExtensionsValidate
    {
        $args = $this->getArgs();

        return new ResourceByProjectKeyExtensionsValidate($args, $this->getClient());
    }
    /**
     */
    public function withKey(?string $key = null): ResourceByProjectKeyExtensionsKeyByKey
    {
        $args = $this->getArgs();
        if (!is_null($key)) {
            $args['key'] = $key;
        }

        return new ResourceByProjectKeyExtensionsKeyByKey($args, $this->getClient());
    }
    /**
     */
    public function withId(?string $ID = null): ResourceByProjectKeyExtensionsByID
    {
        $args = $this->getArgs();
        if (!is_null($ID)) {
            $args['ID'] = $ID;
        }

        return new ResourceByProjectKeyExtensionsByID($args, $this->getClient());
    }

    /**
     * @psalm-param ?object|array|string $body
     * @psalm-param array<string, scalar|scalar[]> $headers
     */
    public function get($body = null, array $headers = []): ByProjectKeyExtensionsGet
    {
        $args = $this->getArgs();

        return new ByProjectKeyExtensionsGet($args['projectKey'], $body, $headers, $this->getClient());
    }
    /**
     * @psalm-param ?object|array|string $body
     * @psalm-param array<string, scalar|scalar[]> $headers
     */
    public function head($body = null, array $headers = []): ByProjectKeyExtensionsHead
    {
        $args = $this->getArgs();

        return new ByProjectKeyExtensionsHead($args['projectKey'], $body, $headers, $this->getClient());
    }
    /**
     * @psalm-param ?ExtensionDraft $body
     * @psalm-param array<string, scalar|scalar[]> $headers
     */
    public function post(?ExtensionDraft $body = null, array $headers = []): ByProjectKeyExtensionsPost
    {
        $args = $this->getArgs();

        return new ByProjectKeyExtensionsPost($args['projectKey'], $body, $headers, $this->getClient());
    }
}
