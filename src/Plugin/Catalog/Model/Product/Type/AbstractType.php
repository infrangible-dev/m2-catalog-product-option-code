<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionCode\Plugin\Catalog\Model\Product\Type;

use FeWeDev\Base\Variables;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option\Value;

/**
 * Stores the codes of the custom options and of their selected values with the order item.
 */
class AbstractType
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Adds "option_code" and "option_value_code" to the options.
     *
     * If several values are selected, their codes are separated by commas, like the IDs in "option_value".
     *
     * @param Product\Type\AbstractType $subject
     * @param array $result
     * @phpstan-param array<string, mixed> $result
     * @param Product $product
     *
     * @return array
     * @phpstan-return array<string, mixed>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetOrderOptions(Product\Type\AbstractType $subject, array $result, Product $product): array
    {
        if (! isset($result['options']) || ! is_array($result['options'])) {
            return $result;
        }

        foreach ($result['options'] as $key => $optionData) {
            if (! is_array($optionData) || ! is_numeric($optionData['option_id'] ?? null)) {
                continue;
            }

            $option = $product->getOptionById((int)$optionData['option_id']);

            if ($option === null) {
                continue;
            }

            $optionCode = $this->variables->stringValueOrDefault($option->getData('code'));

            if ($optionCode !== '') {
                $result['options'][$key]['option_code'] = $optionCode;
            }

            $valueCodes = $this->getValueCodes($option, $optionData['option_value'] ?? null);

            if ($valueCodes !== []) {
                $result['options'][$key]['option_value_code'] = implode(',', $valueCodes);
            }
        }

        return $result;
    }

    /**
     * Returns the codes of the selected values, without the values that have no code.
     *
     * @param Product\Option $option
     * @param mixed $selectedValues the ID of the value, or several IDs separated by commas
     *
     * @return string[]
     */
    private function getValueCodes(Product\Option $option, mixed $selectedValues): array
    {
        $values = $option->getValues() ?? [];
        $codes = [];

        foreach (explode(',', $this->variables->stringValueOrDefault($selectedValues)) as $valueId) {
            foreach ($values as $value) {
                if (! $value instanceof Value) {
                    continue;
                }

                $code = $this->variables->stringValueOrDefault($value->getData('code'));

                if ($code !== '' && $this->variables->stringValueOrDefault($value->getOptionTypeId()) === $valueId) {
                    $codes[] = $code;
                }
            }
        }

        return $codes;
    }
}
