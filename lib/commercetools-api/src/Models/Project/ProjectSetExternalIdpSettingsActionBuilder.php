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
 * @implements Builder<ProjectSetExternalIdpSettingsAction>
 */
final class ProjectSetExternalIdpSettingsActionBuilder implements Builder
{
    /**

     * @var null|ExternalIdpSettings|ExternalIdpSettingsBuilder
     */
    private $externalIdpSettings;

    /**
     * <p>Value to set. If omitted, any existing value is removed.</p>
     *

     * @return null|ExternalIdpSettings
     */
    public function getExternalIdpSettings()
    {
        return $this->externalIdpSettings instanceof ExternalIdpSettingsBuilder ? $this->externalIdpSettings->build() : $this->externalIdpSettings;
    }

    /**
     * @param ?ExternalIdpSettings $externalIdpSettings
     * @return $this
     */
    public function withExternalIdpSettings(?ExternalIdpSettings $externalIdpSettings)
    {
        $this->externalIdpSettings = $externalIdpSettings;

        return $this;
    }

    /**
     * @deprecated use withExternalIdpSettings() instead
     * @return $this
     */
    public function withExternalIdpSettingsBuilder(?ExternalIdpSettingsBuilder $externalIdpSettings)
    {
        $this->externalIdpSettings = $externalIdpSettings;

        return $this;
    }

    public function build(): ProjectSetExternalIdpSettingsAction
    {
        return new ProjectSetExternalIdpSettingsActionModel(
            $this->externalIdpSettings instanceof ExternalIdpSettingsBuilder ? $this->externalIdpSettings->build() : $this->externalIdpSettings
        );
    }

    public static function of(): ProjectSetExternalIdpSettingsActionBuilder
    {
        return new self();
    }
}
