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
final class ProjectSetExternalIdpSettingsActionModel extends JsonObjectModel implements ProjectSetExternalIdpSettingsAction
{
    public const DISCRIMINATOR_VALUE = 'setExternalIdpSettings';
    /**
     *
     * @var ?string
     */
    protected $action;

    /**
     *
     * @var ?ExternalIdpSettings
     */
    protected $externalIdpSettings;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?ExternalIdpSettings $externalIdpSettings = null,
        ?string $action = null
    ) {
        $this->externalIdpSettings = $externalIdpSettings;
        $this->action = $action ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     *
     * @return null|string
     */
    public function getAction()
    {
        if (is_null($this->action)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_ACTION);
            if (is_null($data)) {
                return null;
            }
            $this->action = (string) $data;
        }

        return $this->action;
    }

    /**
     * <p>Value to set. If omitted, any existing value is removed.</p>
     *
     *
     * @return null|ExternalIdpSettings
     */
    public function getExternalIdpSettings()
    {
        if (is_null($this->externalIdpSettings)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_EXTERNAL_IDP_SETTINGS);
            if (is_null($data)) {
                return null;
            }

            $this->externalIdpSettings = ExternalIdpSettingsModel::of($data);
        }

        return $this->externalIdpSettings;
    }


    /**
     * @param ?ExternalIdpSettings $externalIdpSettings
     */
    public function setExternalIdpSettings(?ExternalIdpSettings $externalIdpSettings): void
    {
        $this->externalIdpSettings = $externalIdpSettings;
    }
}
