<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductSearch;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface ProductSearchUserQuery extends JsonObject
{
    public const FIELD_VALUE = 'value';
    public const FIELD_LANGUAGE = 'language';
    public const FIELD_MODE = 'mode';

    /**
     * <p>Search text as entered by the shopper, for example, <code>warm parka for skiing</code>.</p>
     *

     * @return null|string
     */
    public function getValue();

    /**
     * <p>Locale of the search text.
     * The API uses it to select the localized Product fields to match against.
     * Use a Locale that is configured on the Project and used in your localized Product data, for example, <code>en-US</code>.
     * The field is mandatory and has no default. A Locale that isn't configured on the Project returns a <code>400</code> error with the code <a href="ctp:api:type:LanguageNotConfiguredError"><code>LanguageNotConfigured</code></a>.</p>
     *

     * @return null|string
     */
    public function getLanguage();

    /**
     * <p>Search mode that the API applies to <code>value</code>.</p>
     *

     * @return null|string
     */
    public function getMode();

    /**
     * @param ?string $value
     */
    public function setValue(?string $value): void;

    /**
     * @param ?string $language
     */
    public function setLanguage(?string $language): void;

    /**
     * @param ?string $mode
     */
    public function setMode(?string $mode): void;
}
