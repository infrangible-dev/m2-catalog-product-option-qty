<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Block\Product\View\Options;

use Infrangible\CatalogProductOptionQty\Helper\Data;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template;

/**
 * Starts the script for the quantities on the product page.
 */
class Qty extends Template
{
    /**
     * @param Template\Context $context
     * @param Registry $registryHelper
     * @param Data $helper
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Registry $registryHelper,
        protected Data $helper,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the settings of the options as JSON.
     *
     * @return string
     */
    public function getOptionsConfig(): string
    {
        $product = $this->registryHelper->registry('current_product');

        return $product instanceof Product ? $this->helper->getOptionsConfig($product) : '[]';
    }
}
