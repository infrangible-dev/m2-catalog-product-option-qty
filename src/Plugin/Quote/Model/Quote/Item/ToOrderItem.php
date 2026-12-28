<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Plugin\Quote\Model\Quote\Item;

use Magento\Quote\Model\Quote\Address\Item as AddressItem;
use Magento\Quote\Model\Quote\Item;
use Magento\Quote\Model\Quote\Item\ToOrderItem as Converter;

/**
 * Gives the products of child items access to the product with the options.
 */
class ToOrderItem
{
    /**
     * Adds the product of the parent item.
     *
     * @param Converter $subject
     * @param Item|AddressItem $item
     *
     * @return void
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function beforeConvert(Converter $subject, Item|AddressItem $item): void
    {
        $parentItem = $item->getParentItem();

        if ($parentItem) {
            $item->getProduct()->setData('parent_item_product', $parentItem->getProduct());
        }
    }
}
