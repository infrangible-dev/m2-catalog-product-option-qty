<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Test\Unit\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionQty\Observer\AddOnProduct;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Configuration\Item\Option\OptionInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\TestCase;

/**
 * Tests the quantity of add-on products.
 */
class AddOnProductTest extends TestCase
{
    /**
     * The price is multiplied, and the quantity is replaced.
     *
     * @return void
     */
    public function testQty(): void
    {
        $this->assertSame(21.0, $this->execute('3', ['price' => 7.0])->getData('price'));
        $this->assertSame('3', $this->execute('3', ['qty' => 1])->getData('qty'));
    }

    /**
     * Without a quantity nothing changes.
     *
     * @return void
     */
    public function testWithoutQty(): void
    {
        $this->assertSame(7.0, $this->execute(null, ['price' => 7.0])->getData('price'));
        $this->assertFalse($this->execute('3', ['price' => 7.0])->hasData('qty'));
    }

    /**
     * Runs the observer.
     *
     * @param string|null $qty
     * @param array<string, float|int> $data
     *
     * @return DataObject
     */
    private function execute(?string $qty, array $data): DataObject
    {
        $qtyOption = $this->createStub(OptionInterface::class);
        $qtyOption->method('getValue')->willReturn($qty);

        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('5');

        $product = $this->createStub(Product::class);
        $product->method('getCustomOption')->willReturnCallback(
            static fn(string $code): ?OptionInterface => $code === 'option_5_qty' ? $qtyOption : null
        );

        $transportObject = new DataObject($data + ['product' => $product, 'option' => $option]);

        (new AddOnProduct(new Variables()))->execute(new Observer(['data' => $transportObject]));

        return $transportObject;
    }
}
