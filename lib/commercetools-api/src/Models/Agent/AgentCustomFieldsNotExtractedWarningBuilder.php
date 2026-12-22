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
 * @implements Builder<AgentCustomFieldsNotExtractedWarning>
 */
final class AgentCustomFieldsNotExtractedWarningBuilder implements Builder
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

     * @var null|AgentCustomFieldLabels|AgentCustomFieldLabelsBuilder
     */
    private $labels;

    /**
     * <p>Plain text description of the Custom Fields that have no value.</p>
     *

     * @return null|string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * <p><code>key</code> of the <a href="ctp:api:type:Type">Type</a>.</p>
     *

     * @return null|string
     */
    public function getTypeName()
    {
        return $this->typeName;
    }

    /**
     * <p>Names of the configured Custom Fields that have no value.</p>
     *

     * @return null|array
     */
    public function getFields()
    {
        return $this->fields;
    }

    /**
     * <p>Label of a Custom Field, keyed by the field name. Fields without a label are omitted.</p>
     *

     * @return null|AgentCustomFieldLabels
     */
    public function getLabels()
    {
        return $this->labels instanceof AgentCustomFieldLabelsBuilder ? $this->labels->build() : $this->labels;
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

    /**
     * @param ?AgentCustomFieldLabels $labels
     * @return $this
     */
    public function withLabels(?AgentCustomFieldLabels $labels)
    {
        $this->labels = $labels;

        return $this;
    }

    /**
     * @deprecated use withLabels() instead
     * @return $this
     */
    public function withLabelsBuilder(?AgentCustomFieldLabelsBuilder $labels)
    {
        $this->labels = $labels;

        return $this;
    }

    public function build(): AgentCustomFieldsNotExtractedWarning
    {
        return new AgentCustomFieldsNotExtractedWarningModel(
            $this->message,
            $this->typeName,
            $this->fields,
            $this->labels instanceof AgentCustomFieldLabelsBuilder ? $this->labels->build() : $this->labels
        );
    }

    public static function of(): AgentCustomFieldsNotExtractedWarningBuilder
    {
        return new self();
    }
}
