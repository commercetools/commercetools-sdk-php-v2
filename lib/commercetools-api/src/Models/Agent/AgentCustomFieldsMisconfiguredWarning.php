<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Warning\WarningObject;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface AgentCustomFieldsMisconfiguredWarning extends WarningObject
{
    public const FIELD_TYPE_NAME = 'typeName';
    public const FIELD_FIELDS = 'fields';

    /**

     * @return null|string
     */
    public function getCode();

    /**
     * <p>Plain text description of the Type that was not set.</p>
     *

     * @return null|string
     */
    public function getMessage();

    /**
     * <p><code>key</code> of the <a href="ctp:api:type:Type">Type</a> that was not set.</p>
     *

     * @return null|string
     */
    public function getTypeName();

    /**
     * <p>Names of the required fields missing from the Intake configuration, or required fields Intake cannot extract.</p>
     *

     * @return null|array
     */
    public function getFields();

    /**
     * @param ?string $message
     */
    public function setMessage(?string $message): void;

    /**
     * @param ?string $typeName
     */
    public function setTypeName(?string $typeName): void;

    /**
     * @param ?array $fields
     */
    public function setFields(?array $fields): void;
}
