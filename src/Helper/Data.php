<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionQty\Model\OptionQty;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\Phrase;
use Magento\Framework\Serialize\Serializer\JsonHexTag;

/**
 * Prepares the settings of the options for the product page.
 */
class Data
{
    /**
     * @param Variables $variables
     * @param JsonHexTag $json
     * @param OptionQty $optionQty
     */
    public function __construct(
        protected Variables $variables,
        protected JsonHexTag $json,
        protected OptionQty $optionQty
    ) {
    }

    /**
     * Returns the settings of all options with a quantity as JSON.
     *
     * @param Product $product
     *
     * @return string
     */
    public function getOptionsConfig(Product $product): string
    {
        $config = [];
        $values = $this->getSelectedQuantities($product);

        foreach ($product->getOptions() ?? [] as $option) {
            if (! $option instanceof Option || ! $option->getData('qty')) {
                continue;
            }

            $optionId = $this->variables->intValue($option->getId());

            $config[$optionId] = [
                'sync'    => (bool)$option->getData('qty_sync'),
                'select2' => (bool)$option->getData('qty_select2'),
                'unit'    => (bool)$option->getData('qty_unit'),
                'value'   => is_numeric($values[$optionId] ?? null) ? (float)$values[$optionId] : null
            ];

            $steps = $this->optionQty->getSteps($option);

            if (! $steps) {
                continue;
            }

            if ($this->optionQty->hasNone($option)) {
                $noneText = $this->variables->stringValueOrDefault($option->getData('qty_none_text'));

                $config[$optionId]['steps'][] = [
                    'value' => 0,
                    'label' => $noneText === '' ? __('None')->render() : (new Phrase($noneText))->render()
                ];
            }

            foreach ($steps as $step) {
                $config[$optionId]['steps'][] = ['value' => (float)$step, 'label' => $step];
            }
        }

        return $this->json->serialize($config);
    }

    /**
     * Returns the quantities of the cart item that is edited.
     *
     * @param Product $product
     *
     * @return array<int|string, mixed>
     */
    private function getSelectedQuantities(Product $product): array
    {
        $quantities = $product->getPreconfiguredValues()->getData('options_qty');

        return is_array($quantities) ? $quantities : [];
    }
}
