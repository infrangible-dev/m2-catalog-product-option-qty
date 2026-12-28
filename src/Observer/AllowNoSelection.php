<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Observer;

use Infrangible\CatalogProductOptionQty\Model\OptionQty;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Prevents that attributes of add-on products are preselected if the customer can also select no quantity.
 */
class AllowNoSelection implements ObserverInterface
{
    /**
     * @param OptionQty $optionQty
     */
    public function __construct(protected OptionQty $optionQty)
    {
    }

    /**
     * Changes the result of the event.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $transportObject = $observer->getData('data');

        if (! $transportObject instanceof DataObject) {
            return;
        }

        $option = $transportObject->getData('option');

        if ($option instanceof Option && $this->optionQty->hasNone($option)) {
            $transportObject->setData('result', false);
        }
    }
}
