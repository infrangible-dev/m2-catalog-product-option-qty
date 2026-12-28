<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Observer;

use FeWeDev\Base\Variables;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Applies the quantity of an option to the price and the quantity of its add-on product.
 */
class AddOnProduct implements ObserverInterface
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Changes the price or the quantity of the event.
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

        $product = $transportObject->getData('product');
        $option = $transportObject->getData('option');

        if (! $product instanceof Product || ! $option instanceof Option) {
            return;
        }

        $optionId = $this->variables->stringValue($option->getId());
        $qty = $product->getCustomOption(sprintf('option_%s_qty', $optionId))?->getValue();

        if (! is_numeric($qty)) {
            return;
        }

        $price = $transportObject->getData('price');

        if (is_numeric($price)) {
            $transportObject->setData('price', $price * $qty);
        }

        if ($transportObject->hasData('qty')) {
            $transportObject->setData('qty', $qty);
        }
    }
}
