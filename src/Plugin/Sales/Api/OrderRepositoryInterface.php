<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Plugin\Sales\Api;

use Infrangible\CatalogProductOptionQty\Model\OrderOptionQty;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderSearchResultInterface;
use Magento\Sales\Api\OrderRepositoryInterface as OrderRepository;

/**
 * Adds the quantities of the options to orders.
 */
class OrderRepositoryInterface
{
    /**
     * @param OrderOptionQty $orderOptionQty
     */
    public function __construct(protected OrderOptionQty $orderOptionQty)
    {
    }

    /**
     * Adds the quantities to a list of orders.
     *
     * @param OrderRepository $subject
     * @param OrderSearchResultInterface $result
     *
     * @return OrderSearchResultInterface
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetList(
        OrderRepository $subject,
        OrderSearchResultInterface $result
    ): OrderSearchResultInterface {
        foreach ($result->getItems() as $order) {
            $this->orderOptionQty->addToOrder($order);
        }

        return $result;
    }

    /**
     * Adds the quantities to an order.
     *
     * @param OrderRepository $subject
     * @param OrderInterface $result
     *
     * @return OrderInterface
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGet(OrderRepository $subject, OrderInterface $result): OrderInterface
    {
        $this->orderOptionQty->addToOrder($result);

        return $result;
    }
}
