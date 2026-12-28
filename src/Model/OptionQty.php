<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Model;

use FeWeDev\Base\Variables;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;

/**
 * Checks the quantities of options before a product is added to the cart.
 */
class OptionQty
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Removes options without a quantity, so that Magento rejects required ones, and checks the other quantities.
     *
     * @param Product $product
     * @param DataObject $buyRequest
     *
     * @return void
     * @throws LocalizedException
     */
    public function prepareRequest(Product $product, DataObject $buyRequest): void
    {
        $quantities = $buyRequest->getData('options_qty');

        if (! is_array($quantities)) {
            return;
        }

        $options = $buyRequest->getData('options');

        foreach ($quantities as $optionId => $qty) {
            $option = $product->getOptionById($optionId);

            // parts of bundles get the request of the whole bundle
            if (! $option instanceof Option) {
                continue;
            }

            if (! $option->getData('qty')) {
                unset($quantities[$optionId]);

                continue;
            }

            if (! is_array($options) || $this->isNotSelected($options[$optionId] ?? null)) {
                continue;
            }

            $quantities[$optionId] = $this->getValidQty($option, $qty);

            if ($quantities[$optionId] <= 0) {
                unset($options[$optionId]);
            }
        }

        $buyRequest->setData('options_qty', $quantities);

        if (is_array($options)) {
            $buyRequest->setData('options', $options);
        }
    }

    /**
     * Returns the quantities an option offers, or nothing if every quantity can be entered.
     *
     * @param Option $option
     *
     * @return string[]
     */
    public function getSteps(Option $option): array
    {
        $steps = $this->variables->stringValueOrDefault($option->getData('qty_steps'));

        return array_values(array_filter(array_map(trim(...), explode(',', $steps)), is_numeric(...)));
    }

    /**
     * Checks whether the customer can also select no quantity. For required options the text is only a placeholder.
     *
     * @param Option $option
     *
     * @return bool
     */
    public function hasNone(Option $option): bool
    {
        return ! $option->getIsRequire() || ! $this->variables->isEmpty($option->getData('qty_none_text'));
    }

    /**
     * Checks whether the request has no value for an option.
     *
     * @param mixed $value
     *
     * @return bool
     */
    private function isNotSelected(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }

    /**
     * Returns the quantity, or 0 for negative ones.
     *
     * @param Option $option
     * @param mixed $qty
     *
     * @return float
     * @throws LocalizedException
     */
    private function getValidQty(Option $option, mixed $qty): float
    {
        $isValid = is_numeric($qty);
        $number = $isValid ? (float)$qty : 0;
        $steps = array_map(floatval(...), $this->getSteps($option));

        if ($number > 0 && $steps && ! in_array($number, $steps, true)) {
            $isValid = false;
        }

        if (! $isValid) {
            throw new LocalizedException(__('Please select a valid quantity for "%1".', $option->getTitle()));
        }

        return max(0, $number);
    }
}
