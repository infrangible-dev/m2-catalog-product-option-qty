<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Plugin\Catalog\Model\Product\Type;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionQty\Model\OptionQty;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Type\AbstractType as ProductType;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;

/**
 * Takes the quantities of the options from the product page to the cart and the order.
 */
class AbstractType
{
    /**
     * @param Variables $variables
     * @param OptionQty $optionQty
     */
    public function __construct(protected Variables $variables, protected OptionQty $optionQty)
    {
    }

    /**
     * Checks the quantities before Magento checks the options.
     *
     * @param ProductType $subject
     * @param DataObject $buyRequest
     * @param Product $product
     *
     * @return void
     * @throws LocalizedException
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function beforePrepareForCartAdvanced(
        ProductType $subject,
        DataObject $buyRequest,
        Product $product
    ): void {
        $this->optionQty->prepareRequest($product, $buyRequest);
    }

    /**
     * Saves the quantities of the selected options.
     *
     * @param ProductType $subject
     * @param Product[]|string $result
     * @param DataObject $buyRequest
     *
     * @return Product[]|string
     */
    public function afterPrepareForCartAdvanced(
        ProductType $subject,
        array|string $result,
        DataObject $buyRequest
    ): array|string {
        $quantities = $buyRequest->getData('options_qty');

        if (! is_array($result) || ! is_array($quantities)) {
            return $result;
        }

        foreach ($result as $product) {
            $optionIds = $this->variables->stringValueOrDefault($product->getCustomOption('option_ids')?->getValue());

            foreach (explode(',', $optionIds) as $optionId) {
                $qty = $quantities[$optionId] ?? null;

                if (is_numeric($qty) && $qty > 0) {
                    $product->addCustomOption($this->getQtyCode($subject, $optionId), $qty);
                }
            }
        }

        return $result;
    }

    /**
     * Provides the quantities when an item of the cart is edited.
     *
     * @param ProductType $subject
     * @param array $result
     * @param Product $product
     * @param DataObject $buyRequest
     *
     * @phpstan-param array<string, mixed> $result
     *
     * @return array
     * @phpstan-return array<string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterProcessBuyRequest(
        ProductType $subject,
        array $result,
        Product $product,
        DataObject $buyRequest
    ): array {
        $quantities = $buyRequest->getData('options_qty');

        if (is_array($quantities)) {
            $result['options_qty'] = $quantities;
        }

        return $result;
    }

    /**
     * Adds the quantities to the options of the order.
     *
     * @param ProductType $subject
     * @param array $result
     * @param Product $product
     *
     * @phpstan-param array<string, mixed> $result
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    public function afterGetOrderOptions(ProductType $subject, array $result, Product $product): array
    {
        if (! isset($result['options']) || ! is_array($result['options'])) {
            return $result;
        }

        $parentProduct = $product->getData('parent_item_product');
        $optionProduct = $parentProduct instanceof Product ? $parentProduct : $product;

        foreach ($result['options'] as $key => $option) {
            if (! is_array($option) || ! isset($option['option_id'])) {
                continue;
            }

            $optionId = $this->variables->stringValue($option['option_id']);
            $qty = $optionProduct->getCustomOption($this->getQtyCode($subject, $optionId))?->getValue();

            if ($qty) {
                $option['option_qty'] = $qty;
                $result['options'][$key] = $option;
            }
        }

        return $result;
    }

    /**
     * Returns the code of the quantity of an option.
     *
     * @param ProductType $subject
     * @param string $optionId
     *
     * @return string
     */
    private function getQtyCode(ProductType $subject, string $optionId): string
    {
        return sprintf('%s%s_qty', $subject::OPTION_PREFIX, $optionId);
    }
}
