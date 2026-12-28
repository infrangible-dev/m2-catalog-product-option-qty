<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Model;

use FeWeDev\Base\Arrays;
use FeWeDev\Base\Variables;
use Magento\Catalog\Api\Data\CustomOptionExtensionFactory;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Model\Order\Item;

/**
 * Adds the quantities of options to the data of the order API.
 */
class OrderOptionQty
{
    /**
     * @param Arrays $arrays
     * @param Variables $variables
     * @param CustomOptionExtensionFactory $customOptionExtensionFactory
     */
    public function __construct(
        protected Arrays $arrays,
        protected Variables $variables,
        protected CustomOptionExtensionFactory $customOptionExtensionFactory
    ) {
    }

    /**
     * Adds the quantities to all items; orders do not always have shipping assignments.
     *
     * @param OrderInterface $order
     *
     * @return void
     */
    public function addToOrder(OrderInterface $order): void
    {
        $items = [$order->getItems()];

        foreach ($order->getExtensionAttributes()?->getShippingAssignments() ?? [] as $shippingAssignment) {
            $items[] = $shippingAssignment->getItems();
        }

        foreach (array_merge(...$items) as $item) {
            if ($item instanceof Item) {
                $this->addToItem($item);
            }
        }
    }

    /**
     * Adds the quantities to the options of an item.
     *
     * @param Item $item
     *
     * @return void
     */
    public function addToItem(Item $item): void
    {
        $quantities = $this->getQuantities($item);

        foreach ($item->getProductOption()?->getExtensionAttributes()?->getCustomOptions() ?? [] as $customOption) {
            $qty = $quantities[$customOption->getOptionId()] ?? null;

            if ($qty !== null) {
                $extensionAttributes =
                    $customOption->getExtensionAttributes() ?? $this->customOptionExtensionFactory->create();
                $extensionAttributes->setQty($qty);
                $customOption->setExtensionAttributes($extensionAttributes);
            }
        }
    }

    /**
     * Returns the saved quantities by the ID of the option.
     *
     * @param Item $item
     *
     * @return array<int|string, float>
     */
    private function getQuantities(Item $item): array
    {
        $quantities = [];
        $options = $this->arrays->getValue($item->getProductOptions(), 'options', []);

        foreach (is_array($options) ? $options : [] as $option) {
            if (is_array($option) && isset($option['option_id'], $option['option_qty'])) {
                $quantities[$this->variables->stringValue($option['option_id'])] =
                    is_numeric($option['option_qty']) ? (float)$option['option_qty'] : 0.0;
            }
        }

        return $quantities;
    }
}
