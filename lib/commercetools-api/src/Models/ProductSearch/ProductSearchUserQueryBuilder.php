<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductSearch;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<ProductSearchUserQuery>
 */
final class ProductSearchUserQueryBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $value;

    /**

     * @var ?string
     */
    private $language;

    /**

     * @var ?string
     */
    private $mode;

    /**
     * <p>Search text as entered by the shopper, for example, <code>warm parka for skiing</code>.</p>
     *

     * @return null|string
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * <p>Locale of the search text.
     * The API uses it to select the localized Product fields to match against.
     * Use a Locale that is configured on the Project and used in your localized Product data, for example, <code>en-US</code>.
     * The field is mandatory and has no default. A Locale that isn't configured on the Project returns a <code>400</code> error with the code <a href="ctp:api:type:LanguageNotConfiguredError"><code>LanguageNotConfigured</code></a>.</p>
     *

     * @return null|string
     */
    public function getLanguage()
    {
        return $this->language;
    }

    /**
     * <p>Search mode that the API applies to <code>value</code>.</p>
     *

     * @return null|string
     */
    public function getMode()
    {
        return $this->mode;
    }

    /**
     * @param ?string $value
     * @return $this
     */
    public function withValue(?string $value)
    {
        $this->value = $value;

        return $this;
    }

    /**
     * @param ?string $language
     * @return $this
     */
    public function withLanguage(?string $language)
    {
        $this->language = $language;

        return $this;
    }

    /**
     * @param ?string $mode
     * @return $this
     */
    public function withMode(?string $mode)
    {
        $this->mode = $mode;

        return $this;
    }


    public function build(): ProductSearchUserQuery
    {
        return new ProductSearchUserQueryModel(
            $this->value,
            $this->language,
            $this->mode
        );
    }

    public static function of(): ProductSearchUserQueryBuilder
    {
        return new self();
    }
}
