<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionCode\Helper;

use FeWeDev\Base\Variables;
use Magento\Catalog\Api\Data\CustomOptionInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Sales\Model\Order\Item;

/**
 * Adds the codes and labels that are stored with the order items to the custom options of the order API.
 */
class Data
{
    /**
     * @param Variables $variables
     * @param Option $productOption
     * @param string[] $valueTypes groups of the option types with selectable values
     */
    public function __construct(
        protected Variables $variables,
        protected Option $productOption,
        protected array $valueTypes
    ) {
    }

    /**
     * Adds the codes and labels to all items of the order, also to the items of its shipping assignments.
     *
     * @param OrderInterface $order
     *
     * @return void
     */
    public function addCodeAndLabelToOrder(OrderInterface $order): void
    {
        $this->addCodeAndLabelToOrderItems($order->getItems());

        foreach ($order->getExtensionAttributes()?->getShippingAssignments() ?? [] as $shippingAssignment) {
            $this->addCodeAndLabelToOrderItems($shippingAssignment->getItems());
        }
    }

    /**
     * Adds the codes and labels to the custom options of the order item.
     *
     * @param Item $item
     *
     * @return void
     */
    public function addCodeAndLabelToOrderItem(Item $item): void
    {
        $itemOptions = $this->getItemOptions($item);

        if ($itemOptions === []) {
            return;
        }

        foreach ($item->getProductOption()?->getExtensionAttributes()?->getCustomOptions() ?? [] as $customOption) {
            $optionId = $this->variables->stringValueOrDefault($customOption->getOptionId());

            if (isset($itemOptions[$optionId])) {
                $this->addCodeAndLabelToCustomOption($customOption, $itemOptions[$optionId]);
            }
        }
    }

    /**
     * Adds the codes and labels to the order items.
     *
     * @param OrderItemInterface[]|null $items
     *
     * @return void
     */
    private function addCodeAndLabelToOrderItems(?array $items): void
    {
        foreach ($items ?? [] as $item) {
            if ($item instanceof Item) {
                $this->addCodeAndLabelToOrderItem($item);
            }
        }
    }

    /**
     * Returns the options that are stored with the order item by their IDs.
     *
     * @param Item $item
     *
     * @return array<int|string, array<int|string, mixed>>
     */
    private function getItemOptions(Item $item): array
    {
        $itemOptions = [];

        // null if the item has no options, other than documented
        foreach ($item->getProductOptionByCode('options') ?: [] as $option) {
            if (is_array($option) && isset($option['option_id'])) {
                $itemOptions[$this->variables->stringValueOrDefault($option['option_id'])] = $option;
            }
        }

        return $itemOptions;
    }

    /**
     * Adds the codes and labels to the custom option.
     *
     * @param CustomOptionInterface $customOption
     * @param array $itemOption
     * @phpstan-param array<int|string, mixed> $itemOption
     *
     * @return void
     */
    private function addCodeAndLabelToCustomOption(CustomOptionInterface $customOption, array $itemOption): void
    {
        $extensionAttributes = $customOption->getExtensionAttributes();

        if ($extensionAttributes === null) {
            return;
        }

        if (isset($itemOption['option_code'])) {
            $extensionAttributes->setOptionCode($this->variables->stringValueOrDefault($itemOption['option_code']));
        }

        if (isset($itemOption['label'])) {
            $extensionAttributes->setOptionLabel($this->variables->stringValueOrDefault($itemOption['label']));
        }

        $group = $this->productOption->getGroupByType(
            $this->variables->stringValueOrDefault($itemOption['option_type'] ?? null)
        );

        if (in_array($group, $this->valueTypes, true)) {
            if (isset($itemOption['option_value_code'])) {
                $extensionAttributes->setOptionValueCode(
                    $this->variables->stringValueOrDefault($itemOption['option_value_code'])
                );
            }

            if (isset($itemOption['value'])) {
                // Magento stores the value escaped for HTML
                $extensionAttributes->setOptionValueLabel(
                    htmlspecialchars_decode($this->variables->stringValueOrDefault($itemOption['value']), ENT_QUOTES)
                );
            }
        }
    }
}
