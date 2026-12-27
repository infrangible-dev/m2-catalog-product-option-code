<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionCode\Test\Unit\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionCode\Helper\Data;
use Magento\Catalog\Api\Data\CustomOptionInterface;
use Magento\Catalog\Api\Data\ProductOptionInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\ShippingAssignmentInterface;
use Magento\Sales\Model\Order\Item;
use PHPUnit\Framework\TestCase;

/**
 * Tests adding the stored codes and labels to the custom options of orders.
 *
 * The extension attributes are generated: the unit test bootstrap generates them without the attributes of the
 * configuration, so data objects stand in for them.
 */
class DataTest extends TestCase
{
    /**
     * Options with selectable values get the codes and labels of the option and of the values.
     *
     * @return void
     */
    public function testOptionWithValues(): void
    {
        $attributes = new DataObject();

        $this->createHelper()->addCodeAndLabelToOrderItem(
            $this->createItem(
                $attributes,
                [
                    'option_id'         => '5',
                    'option_type'       => 'checkbox',
                    'label'             => 'Extras',
                    'value'             => 'Bow &amp; Card',
                    'option_code'       => 'EXT',
                    'option_value_code' => 'BOW,CARD'
                ]
            )
        );

        $this->assertSame(
            [
                'option_code'        => 'EXT',
                'option_label'       => 'Extras',
                'option_value_code'  => 'BOW,CARD',
                'option_value_label' => 'Bow & Card'
            ],
            $attributes->getData()
        );
    }

    /**
     * Options with a text have no code and label of a value; missing codes are left out.
     *
     * @return void
     */
    public function testOptionWithText(): void
    {
        $attributes = new DataObject();

        $this->createHelper()->addCodeAndLabelToOrderItem(
            $this->createItem(
                $attributes,
                ['option_id' => 5, 'option_type' => 'field', 'label' => 'Engraving', 'value' => 'Olivia']
            )
        );

        $this->assertSame(['option_label' => 'Engraving'], $attributes->getData());
    }

    /**
     * Orders without shipping assignments, for example while the confirmation email is created, cause no error.
     *
     * @return void
     */
    public function testOrderWithoutShippingAssignments(): void
    {
        $attributes = new DataObject();

        $order = $this->createStub(OrderInterface::class);
        $order->method('getItems')->willReturn([$this->createItem($attributes, $this->getItemOption())]);
        $order->method('getExtensionAttributes')->willReturn(new DataObject());

        $this->createHelper()->addCodeAndLabelToOrder($order);

        $this->assertSame('EXT', $attributes->getData('option_code'));
    }

    /**
     * The items of the shipping assignments get the codes, too.
     *
     * @return void
     */
    public function testShippingAssignments(): void
    {
        $attributes = new DataObject();

        $shippingAssignment = $this->createStub(ShippingAssignmentInterface::class);
        $shippingAssignment->method('getItems')->willReturn([$this->createItem($attributes, $this->getItemOption())]);

        $order = $this->createStub(OrderInterface::class);
        $order->method('getExtensionAttributes')->willReturn(
            new DataObject(['shipping_assignments' => [$shippingAssignment]])
        );

        $this->createHelper()->addCodeAndLabelToOrder($order);

        $this->assertSame('EXT', $attributes->getData('option_code'));
    }

    /**
     * Items without options stay unchanged.
     *
     * @return void
     */
    public function testItemWithoutOptions(): void
    {
        $attributes = new DataObject();

        $this->createHelper()->addCodeAndLabelToOrderItem($this->createItem($attributes, null));

        $this->assertSame([], $attributes->getData());
    }

    /**
     * Returns a stored option.
     *
     * @return array<string, string>
     */
    private function getItemOption(): array
    {
        return ['option_id' => '5', 'option_type' => 'field', 'label' => 'Extras', 'option_code' => 'EXT'];
    }

    /**
     * Creates an order item with the custom option 5.
     *
     * @param DataObject $extensionAttributes
     * @param array|null $itemOption
     * @phpstan-param array<string, mixed>|null $itemOption
     *
     * @return Item
     */
    private function createItem(DataObject $extensionAttributes, ?array $itemOption): Item
    {
        $customOption = $this->createStub(CustomOptionInterface::class);
        $customOption->method('getOptionId')->willReturn('5');
        $customOption->method('getExtensionAttributes')->willReturn($extensionAttributes);

        $productOption = $this->createStub(ProductOptionInterface::class);
        $productOption->method('getExtensionAttributes')->willReturn(
            new DataObject(['custom_options' => [$customOption]])
        );

        $item = $this->createStub(Item::class);
        $item->method('getProductOptionByCode')->willReturn($itemOption === null ? null : [$itemOption]);
        $item->method('getProductOption')->willReturn($productOption);

        return $item;
    }

    /**
     * Creates the helper.
     *
     * @return Data
     */
    private function createHelper(): Data
    {
        $productOption = $this->createStub(Option::class);
        $productOption->method('getGroupByType')->willReturnCallback(
            fn (string $type): string => $type === 'checkbox' ? 'select' : 'text'
        );

        return new Data(new Variables(), $productOption, ['select' => 'select']);
    }
}
