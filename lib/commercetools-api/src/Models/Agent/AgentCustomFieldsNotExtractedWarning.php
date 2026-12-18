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

interface AgentCustomFieldsNotExtractedWarning extends WarningObject
{
    public const FIELD_TYPE_NAME = 'typeName';
    public const FIELD_FIELDS = 'fields';
    public const FIELD_LABELS = 'labels';

    /**

     * @return null|string
     */
    public function getCode();

    /**
     * <p>Plain text description of the Custom Fields that have no value.</p>
     *

     * @return null|string
     */
    public function getMessage();

    /**
     * <p><code>key</code> of the <a href="ctp:api:type:Type">Type</a>.</p>
     *

     * @return null|string
     */
    public function getTypeName();

    /**
     * <p>Names of the configured Custom Fields that have no value.</p>
     *

     * @return null|array
     */
    public function getFields();

    /**
     * <p>Label of a Custom Field, keyed by the field name. Fields without a label are omitted.</p>
     *

     * @return null|AgentCustomFieldLabels
     */
    public function getLabels();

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

    /**
     * @param ?AgentCustomFieldLabels $labels
     */
    public function setLabels(?AgentCustomFieldLabels $labels): void;
}
