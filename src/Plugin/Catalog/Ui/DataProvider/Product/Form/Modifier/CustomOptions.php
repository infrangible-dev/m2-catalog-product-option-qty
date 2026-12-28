<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionQty\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use Magento\Framework\Phrase;
use Magento\Ui\Component\Form\Element\Checkbox;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Element\Input;
use Magento\Ui\Component\Form\Field;

/**
 * Adds the settings of the quantity to the options in the product form.
 */
class CustomOptions
{
    public const FIELD_QTY_NAME = 'qty';
    public const FIELD_QTY_STEPS_NAME = 'qty_steps';
    public const FIELD_QTY_NONE_TEXT_NAME = 'qty_none_text';
    public const FIELD_QTY_SYNC_NAME = 'qty_sync';
    public const FIELD_QTY_SELECT2_NAME = 'qty_select2';
    public const FIELD_QTY_UNIT_NAME = 'qty_unit';

    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds the fields.
     *
     * @param CustomOptionsModifier $subject
     * @param array $meta
     *
     * @phpstan-param array<int|string, mixed> $meta
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(CustomOptionsModifier $subject, array $meta): array
    {
        $fields = [
            $this->getCheckboxConfig(static::FIELD_QTY_NAME, __('Qty')),
            $this->getInputConfig(static::FIELD_QTY_STEPS_NAME, __('Qty Steps')),
            $this->getInputConfig(static::FIELD_QTY_NONE_TEXT_NAME, __('None Text')),
            $this->getCheckboxConfig(static::FIELD_QTY_SYNC_NAME, __('Qty Sync')),
            $this->getCheckboxConfig(static::FIELD_QTY_SELECT2_NAME, __('Qty Select2')),
            $this->getCheckboxConfig(static::FIELD_QTY_UNIT_NAME, __('Qty Unit Price'))
        ];

        foreach ($fields as $index => $config) {
            $meta = $this->arrays->addDeepValue(
                $meta,
                [
                    CustomOptionsModifier::GROUP_CUSTOM_OPTIONS_NAME,
                    'children',
                    CustomOptionsModifier::GRID_OPTIONS_NAME,
                    'children',
                    'record',
                    'children',
                    CustomOptionsModifier::CONTAINER_OPTION,
                    'children',
                    CustomOptionsModifier::CONTAINER_COMMON_NAME,
                    'children',
                    $config['dataScope']
                ],
                ['arguments' => ['data' => ['config' => $config + ['sortOrder' => 41 + $index]]]]
            );
        }

        return $meta;
    }

    /**
     * Returns the configuration of a text field.
     *
     * @param string $name
     * @param Phrase $label
     *
     * @return array
     * @phpstan-return array{dataScope: string, ...}
     */
    protected function getInputConfig(string $name, Phrase $label): array
    {
        return [
            'label'         => $label,
            'componentType' => Field::NAME,
            'formElement'   => Input::NAME,
            'dataScope'     => $name,
            'dataType'      => Text::NAME
        ];
    }

    /**
     * Returns the configuration of a checkbox.
     *
     * @param string $name
     * @param Phrase $label
     *
     * @return array
     * @phpstan-return array{dataScope: string, ...}
     */
    protected function getCheckboxConfig(string $name, Phrase $label): array
    {
        return [
            'label'         => $label,
            'componentType' => Field::NAME,
            'formElement'   => Checkbox::NAME,
            'dataScope'     => $name,
            'dataType'      => Text::NAME,
            'value'         => '0',
            'valueMap'      => ['true' => '1', 'false' => '0']
        ];
    }
}
