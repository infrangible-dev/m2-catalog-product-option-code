<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionCode\Plugin\Sales\Api;

use Infrangible\CatalogProductOptionCode\Helper\Data;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderSearchResultInterface;

/**
 * Adds the codes and labels of the custom options to the orders.
 */
class OrderRepositoryInterface
{
    /**
     * @param Data $helper
     */
    public function __construct(protected Data $helper)
    {
    }

    /**
     * Adds the codes and labels to the orders of a list.
     *
     * @param \Magento\Sales\Api\OrderRepositoryInterface $subject
     * @param OrderSearchResultInterface $result
     *
     * @return OrderSearchResultInterface
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetList(
        \Magento\Sales\Api\OrderRepositoryInterface $subject,
        OrderSearchResultInterface $result
    ): OrderSearchResultInterface {
        foreach ($result->getItems() as $order) {
            $this->helper->addCodeAndLabelToOrder($order);
        }

        return $result;
    }

    /**
     * Adds the codes and labels to a single order.
     *
     * @param \Magento\Sales\Api\OrderRepositoryInterface $subject
     * @param OrderInterface $result
     *
     * @return OrderInterface
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGet(
        \Magento\Sales\Api\OrderRepositoryInterface $subject,
        OrderInterface $result
    ): OrderInterface {
        $this->helper->addCodeAndLabelToOrder($result);

        return $result;
    }
}
