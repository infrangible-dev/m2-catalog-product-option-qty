<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionQty\Model\OptionQty;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the checks of the quantities.
 */
class OptionQtyTest extends TestCase
{
    /**
     * Valid quantities are kept, and options without a quantity are removed.
     *
     * @dataProvider getValidQuantities
     *
     * @param array<string, string|int> $settings
     * @param string|float $qty
     * @param array<int, string> $expectedOptions
     * @param array<int, float> $expectedQuantities
     *
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getValidQuantities')]
    public function testValid(
        array $settings,
        string|float $qty,
        array $expectedOptions,
        array $expectedQuantities
    ): void {
        $request = new DataObject(['options' => [5 => '11'], 'options_qty' => [5 => $qty]]);

        $this->getOptionQty()->prepareRequest($this->createProduct($settings), $request);

        $this->assertSame($expectedOptions, $request->getData('options'));
        $this->assertSame($expectedQuantities, $request->getData('options_qty'));
    }

    /**
     * Returns valid quantities.
     *
     * @return array<string, array{array<string, string|int>, string|float, array<int, string>, array<int, float>}>
     */
    public static function getValidQuantities(): array
    {
        $steps = ['qty' => 1, 'qty_steps' => '1, 2,5'];

        return [
            'number'       => [['qty' => 1], '3', [5 => '11'], [5 => 3.0]],
            'decimals'     => [['qty' => 1], '1.5', [5 => '11'], [5 => 1.5]],
            'step'         => [$steps, '2', [5 => '11'], [5 => 2.0]],
            'nothing'      => [['qty' => 1], '0', [], [5 => 0.0]],
            'negative'     => [['qty' => 1], '-2', [], [5 => 0.0]],
            'no step'      => [$steps, 0.0, [], [5 => 0.0]],
            'not switched' => [['qty' => 0], '3', [5 => '11'], []]
        ];
    }

    /**
     * Text and quantities the option does not offer are rejected.
     *
     * @dataProvider getInvalidQuantities
     *
     * @param mixed $qty
     * @param string $steps
     *
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidQuantities')]
    public function testInvalid(mixed $qty, string $steps): void
    {
        $this->expectException(LocalizedException::class);

        $this->getOptionQty()->prepareRequest(
            $this->createProduct(['qty' => 1, 'qty_steps' => $steps]),
            new DataObject(['options' => [5 => '11'], 'options_qty' => [5 => $qty]])
        );
    }

    /**
     * Returns invalid quantities.
     *
     * @return array<string, array{mixed, string}>
     */
    public static function getInvalidQuantities(): array
    {
        return [
            'text'         => ['abc', ''],
            'empty'        => ['', ''],
            'list'         => [['1'], ''],
            'unknown step' => ['3', '1,2,5']
        ];
    }

    /**
     * Quantities of options that are not selected or belong to another product are not checked.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testNotChecked(): void
    {
        $request = new DataObject(['options' => [5 => '', 6 => '12'], 'options_qty' => [5 => 'abc', 6 => 'abc']]);

        $this->getOptionQty()->prepareRequest($this->createProduct(['qty' => 1]), $request);

        $this->assertSame([5 => 'abc', 6 => 'abc'], $request->getData('options_qty'));
        $this->assertSame([5 => '', 6 => '12'], $request->getData('options'));
    }

    /**
     * Requests without quantities stay unchanged.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testWithoutQuantities(): void
    {
        $request = new DataObject(['options' => [5 => '11']]);

        $this->getOptionQty()->prepareRequest($this->createProduct(['qty' => 1]), $request);

        $this->assertSame(['options' => [5 => '11']], $request->getData());
    }

    /**
     * Creates the class to test.
     *
     * @return OptionQty
     */
    private function getOptionQty(): OptionQty
    {
        return new OptionQty(new Variables());
    }

    /**
     * Creates a product with one option with the ID 5.
     *
     * @param array<string, string|int> $settings
     *
     * @return Product
     */
    private function createProduct(array $settings): Product
    {
        $option = $this->createStub(Option::class);
        $option->method('getData')->willReturnCallback(
            static fn(string $key): string|int|null => $settings[$key] ?? null
        );
        $option->method('getTitle')->willReturn('Battery');

        $product = $this->createStub(Product::class);
        $product->method('getOptionById')->willReturnCallback(
            static fn(int $optionId): ?Option => $optionId === 5 ? $option : null
        );

        return $product;
    }
}
