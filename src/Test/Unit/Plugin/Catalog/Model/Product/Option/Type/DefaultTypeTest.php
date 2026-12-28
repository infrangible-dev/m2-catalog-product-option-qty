<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Test\Unit\Plugin\Catalog\Model\Product\Option\Type;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionQty\Plugin\Catalog\Model\Product\Option\Type\DefaultType;
use Magento\Catalog\Model\Product\Option\Type\DefaultType as OptionType;
use Magento\Quote\Model\Quote\Item;
use Magento\Quote\Model\Quote\Item\Option;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the price and the displayed value of options with a quantity.
 */
class DefaultTypeTest extends TestCase
{
    /**
     * The price is multiplied, and the value shows the quantity once.
     *
     * @dataProvider getQuantities
     *
     * @param string|null $qty
     * @param float $expectedPrice
     * @param string $expectedValue
     *
     * @return void
     */
    #[DataProvider('getQuantities')]
    public function testQty(?string $qty, float $expectedPrice, string $expectedValue): void
    {
        $plugin = new DefaultType(new Variables());
        $subject = $this->createOptionType($qty);

        $this->assertSame($expectedPrice, $plugin->afterGetOptionPrice($subject, 5.0));

        $value = $plugin->afterGetFormattedOptionValue($subject, 'Black');

        $this->assertSame($expectedValue, $value);
        $this->assertSame($expectedValue, $plugin->afterGetPrintableOptionValue($subject, $value));
        $this->assertSame($expectedValue, $plugin->afterGetPrintableOptionValue($subject, 'Black'));
    }

    /**
     * Returns quantities with the expected price and value.
     *
     * @return array<string, array{string|null, float, string}>
     */
    public static function getQuantities(): array
    {
        return [
            'without'  => [null, 5.0, 'Black'],
            'one'      => ['1', 5.0, 'Black'],
            'several'  => ['3', 15.0, '3 x Black'],
            'decimals' => ['1.5', 7.5, '1.5 x Black'],
            'half'     => ['0.5', 2.5, '0.5 x Black']
        ];
    }

    /**
     * Options that do not belong to an item stay unchanged.
     *
     * @return void
     */
    public function testWithoutItem(): void
    {
        $plugin = new DefaultType(new Variables());
        $subject = $this->createStub(OptionType::class);

        $this->assertNull($plugin->afterGetOptionPrice($subject, null));
        $this->assertSame('Black', $plugin->afterGetFormattedOptionValue($subject, 'Black'));
    }

    /**
     * Creates the type of an option of an item.
     *
     * @param string|null $qty
     *
     * @return OptionType
     */
    private function createOptionType(?string $qty): OptionType
    {
        $qtyOption = null;

        if ($qty !== null) {
            $qtyOption = $this->createStub(Option::class);
            $qtyOption->method('getValue')->willReturn($qty);
        }

        $item = $this->createStub(Item::class);
        $item->method('getOptionByCode')->willReturnCallback(
            static fn(string $code): ?Option => $code === 'option_5_qty' ? $qtyOption : null
        );

        $itemOption = $this->createStub(Option::class);
        $itemOption->method('getItem')->willReturn($item);
        $itemOption->method('getData')->willReturn('option_5');

        $subject = $this->createStub(OptionType::class);
        $subject->method('getData')->willReturn($itemOption);

        return $subject;
    }
}
