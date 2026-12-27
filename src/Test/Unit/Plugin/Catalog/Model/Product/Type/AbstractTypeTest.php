<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionCode\Test\Unit\Plugin\Catalog\Model\Product\Type;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionCode\Plugin\Catalog\Model\Product\Type\AbstractType;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use PHPUnit\Framework\TestCase;

/**
 * Tests storing the codes with the options of an order item.
 */
class AbstractTypeTest extends TestCase
{
    /**
     * The codes of all selected values are stored in the order of their IDs, values without a code are left out.
     *
     * @return void
     */
    public function testCodesOfSelectedValues(): void
    {
        $this->assertSame(
            ['option_id' => '5', 'option_value' => '1', 'option_code' => 'EXT', 'option_value_code' => 'BOW'],
            $this->getOrderOption('EXT', '1')
        );
        $this->assertSame(
            ['option_id' => '5', 'option_value' => '2,1', 'option_code' => 'EXT', 'option_value_code' => 'CARD,BOW'],
            $this->getOrderOption('EXT', '2,1')
        );
        $this->assertSame(
            ['option_id' => '5', 'option_value' => '3,2', 'option_value_code' => 'CARD'],
            $this->getOrderOption(null, '3,2')
        );
        $this->assertSame(['option_id' => '5', 'option_value' => '3'], $this->getOrderOption('', '3'));
    }

    /**
     * Products without options stay unchanged.
     *
     * @return void
     */
    public function testWithoutOptions(): void
    {
        $this->assertSame(
            ['info_buyRequest' => []],
            (new AbstractType(new Variables()))->afterGetOrderOptions(
                $this->createStub(Product\Type\AbstractType::class),
                ['info_buyRequest' => []],
                $this->createStub(Product::class)
            )
        );
    }

    /**
     * Returns the stored data of an option with the values 1 (BOW), 2 (CARD) and 3 (without a code).
     *
     * @param string|null $optionCode
     * @param string $selectedValues
     *
     * @return mixed
     */
    private function getOrderOption(?string $optionCode, string $selectedValues): mixed
    {
        $values = [];

        foreach ([1 => 'BOW', 2 => 'CARD', 3 => null] as $valueId => $code) {
            $value = $this->createStub(Value::class);
            $value->method('getOptionTypeId')->willReturn((string)$valueId);
            $value->method('getData')->willReturn($code);

            $values[$valueId] = $value;
        }

        $option = $this->createStub(Option::class);
        $option->method('getData')->willReturn($optionCode);
        $option->method('getValues')->willReturn($values);

        $product = $this->createStub(Product::class);
        $product->method('getOptionById')->willReturn($option);

        $result = (new AbstractType(new Variables()))->afterGetOrderOptions(
            $this->createStub(Product\Type\AbstractType::class),
            ['options' => [['option_id' => '5', 'option_value' => $selectedValues]]],
            $product
        );

        return is_array($result['options']) ? $result['options'][0] : null;
    }
}
