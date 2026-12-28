<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Plugin\Catalog\Model\Product\Option\Type;

use FeWeDev\Base\Variables;
use Magento\Catalog\Model\Product\Option\Type\DefaultType as OptionType;
use Magento\Quote\Model\Quote\Item\Option;

/**
 * Applies the quantity to the price and the displayed value of an option.
 */
class DefaultType
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Multiplies the price with the quantity.
     *
     * @param OptionType $subject
     * @param float|null $result
     *
     * @return float|null
     */
    public function afterGetOptionPrice(OptionType $subject, ?float $result): ?float
    {
        $qty = $this->getQty($subject);

        return $result === null || $qty === null ? $result : $result * $qty;
    }

    /**
     * Adds the quantity to the value in the cart.
     *
     * @param OptionType $subject
     * @param string|null $result
     *
     * @return string|null
     */
    public function afterGetFormattedOptionValue(OptionType $subject, ?string $result): ?string
    {
        return $this->addQty($subject, $result);
    }

    /**
     * Adds the quantity to the value in orders. Most types already use the value of the cart for it.
     *
     * @param OptionType $subject
     * @param string|null $result
     *
     * @return string|null
     */
    public function afterGetPrintableOptionValue(OptionType $subject, ?string $result): ?string
    {
        return $this->addQty($subject, $result);
    }

    /**
     * Adds the quantity to a value that does not have it yet.
     *
     * @param OptionType $subject
     * @param string|null $value
     *
     * @return string|null
     */
    private function addQty(OptionType $subject, ?string $value): ?string
    {
        $qty = $this->getQty($subject);

        if ($value === null || $qty === null || $qty === 1.0) {
            return $value;
        }

        $prefix = sprintf('%s x ', $qty);

        return str_starts_with($value, $prefix) ? $value : $prefix . $value;
    }

    /**
     * Returns the quantity the customer selected for the option.
     *
     * @param OptionType $subject
     *
     * @return float|null
     */
    private function getQty(OptionType $subject): ?float
    {
        $itemOption = $subject->getData('configuration_item_option');

        if (! $itemOption instanceof Option) {
            return null;
        }

        $code = $this->variables->stringValue($itemOption->getData('code')) . '_qty';
        $qtyOption = $itemOption->getItem()->getOptionByCode($code);
        $qty = $qtyOption instanceof Option ? $qtyOption->getValue() : null;

        return is_numeric($qty) ? (float)$qty : null;
    }
}
