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
final class AgentCustomFieldsMisconfiguredWarningModel extends JsonObjectModel implements AgentCustomFieldsMisconfiguredWarning
{
    public const DISCRIMINATOR_VALUE = 'CustomFieldsMisconfigured';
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
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $message = null,
        ?string $typeName = null,
        ?array $fields = null,
        ?string $code = null
    ) {
        $this->message = $message;
        $this->typeName = $typeName;
        $this->fields = $fields;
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
     * <p>Plain text description of the Type that was not set.</p>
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
     * <p><code>key</code> of the <a href="ctp:api:type:Type">Type</a> that was not set.</p>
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
     * <p>Names of the required fields missing from the Intake configuration, or required fields Intake cannot extract.</p>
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
}
