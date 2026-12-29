<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Warning\WarningObject;
use Commercetools\Api\Models\Warning\WarningObjectModel;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class AgentCustomFieldsNotExtractedWarningModel extends JsonObjectModel implements AgentCustomFieldsNotExtractedWarning
{
    public const DISCRIMINATOR_VALUE = 'CustomFieldsNotExtracted';
    /**
     *
     * @var ?string
     */
    protected $code;

    /**
     *
     * @var ?string
     */
    protected $message;

    /**
     *
     * @var ?string
     */
    protected $typeName;

    /**
     *
     * @var ?array
     */
    protected $fields;

    /**
     *
     * @var ?AgentCustomFieldLabels
     */
    protected $labels;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $message = null,
        ?string $typeName = null,
        ?array $fields = null,
        ?AgentCustomFieldLabels $labels = null,
        ?string $code = null
    ) {
        $this->message = $message;
        $this->typeName = $typeName;
        $this->fields = $fields;
        $this->labels = $labels;
        $this->code = $code ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     *
     * @return null|string
     */
    public function getCode()
    {
        if (is_null($this->code)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_CODE);
            if (is_null($data)) {
                return null;
            }
            $this->code = (string) $data;
        }

        return $this->code;
    }

    /**
     * <p>Plain text description of the Custom Fields that have no value.</p>
     *
     *
     * @return null|string
     */
    public function getMessage()
    {
        if (is_null($this->message)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_MESSAGE);
            if (is_null($data)) {
                return null;
            }
            $this->message = (string) $data;
        }

        return $this->message;
    }

    /**
     * <p><code>key</code> of the <a href="ctp:api:type:Type">Type</a>.</p>
     *
     *
     * @return null|string
     */
    public function getTypeName()
    {
        if (is_null($this->typeName)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_TYPE_NAME);
            if (is_null($data)) {
                return null;
            }
            $this->typeName = (string) $data;
        }

        return $this->typeName;
    }

    /**
     * <p>Names of the configured Custom Fields that have no value.</p>
     *
     *
     * @return null|array
     */
    public function getFields()
    {
        if (is_null($this->fields)) {
            /** @psalm-var ?list<mixed> $data */
            $data = $this->raw(self::FIELD_FIELDS);
            if (is_null($data)) {
                return null;
            }
            $this->fields = $data;
        }

        return $this->fields;
    }

    /**
     * <p>Label of a Custom Field, keyed by the field name. Fields without a label are omitted.</p>
     *
     *
     * @return null|AgentCustomFieldLabels
     */
    public function getLabels()
    {
        if (is_null($this->labels)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_LABELS);
            if (is_null($data)) {
                return null;
            }

            $this->labels = AgentCustomFieldLabelsModel::of($data);
        }

        return $this->labels;
    }


    /**
     * @param ?string $message
     */
    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    /**
     * @param ?string $typeName
     */
    public function setTypeName(?string $typeName): void
    {
        $this->typeName = $typeName;
    }

    /**
     * @param ?array $fields
     */
    public function setFields(?array $fields): void
    {
        $this->fields = $fields;
    }

    /**
     * @param ?AgentCustomFieldLabels $labels
     */
    public function setLabels(?AgentCustomFieldLabels $labels): void
    {
        $this->labels = $labels;
    }
}
