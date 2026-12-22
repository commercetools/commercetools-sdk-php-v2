<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Warning\WarningObject;
use Commercetools\Api\Models\Warning\WarningObjectBuilder;
use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<AgentRequiredCustomFieldsMissingWarning>
 */
final class AgentRequiredCustomFieldsMissingWarningBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $message;

    /**

     * @var ?string
     */
    private $typeName;

    /**

     * @var ?array
     */
    private $fields;

    /**
     * <p>Plain text description of the required Custom Fields that were not in the input.</p>
     *

     * @return null|string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * <p><code>key</code> of the <a href="ctp:api:type:Type">Type</a> that was not set.</p>
     *

     * @return null|string
     */
    public function getTypeName()
    {
        return $this->typeName;
    }

    /**
     * <p>Names of the required Custom Fields that were not in the input.</p>
     *

     * @return null|array
     */
    public function getFields()
    {
        return $this->fields;
    }

    /**
     * @param ?string $message
     * @return $this
     */
    public function withMessage(?string $message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * @param ?string $typeName
     * @return $this
     */
    public function withTypeName(?string $typeName)
    {
        $this->typeName = $typeName;

        return $this;
    }

    /**
     * @param ?array $fields
     * @return $this
     */
    public function withFields(?array $fields)
    {
        $this->fields = $fields;

        return $this;
    }


    public function build(): AgentRequiredCustomFieldsMissingWarning
    {
        return new AgentRequiredCustomFieldsMissingWarningModel(
            $this->message,
            $this->typeName,
            $this->fields
        );
    }

    public static function of(): AgentRequiredCustomFieldsMissingWarningBuilder
    {
        return new self();
    }
}
