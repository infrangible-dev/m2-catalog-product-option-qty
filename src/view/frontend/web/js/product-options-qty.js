/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'underscore',
    'mage/translate',
    'domReady',
    'Infrangible_Select2/js/select2'
], function ($, _, $t, domReady) {
    'use strict';

    /**
     * @typedef {Object} QtyConfig
     * @property {Boolean} sync
     * @property {Boolean} select2
     * @property {Boolean} unit
     * @property {(Number|null)} value
     * @property {(Object[]|undefined)} steps
     */

    return $.widget('infrangible.productOptionsQty', {
        options: {
            options: {},
            productQtySelector: '#product_addtocart_form .box-tocart .field.qty #qty'
        },

        _create: function () {
            domReady(function () {
                _.each(this.options.options, function (config, optionId) {
                    const field = this.element.find('div[data-option-id="' + optionId + '"] > div.field'),
                        control = field.find('> div.control, > fieldset > div.control').first();

                    if (control.length) {
                        this._addQty(control, optionId, config);
                    }
                }.bind(this));
            }.bind(this));
        },

        /**
         * Adds the quantity to an option.
         *
         * @param {jQuery} control
         * @param {String} optionId
         * @param {QtyConfig} config
         *
         * @private
         */
        _addQty: function (control, optionId, config) {
            const field = config.steps ? this._createSelect(optionId, config.steps) : this._createInput(optionId);

            control.prepend(this._createWrapper(field, config));

            if (config.value !== null) {
                this._setValue(field, config);
            }

            this._updateState(control, field);

            if (config.select2) {
                this._initSelect2(field);
            }

            field.on('catalog-option-unit-price', function (event, unitPrice) {
                this._showUnitPrice(field, config, unitPrice);
            }.bind(this));

            field.on('input change', this._updateOption.bind(this, control, field));

            if (config.sync) {
                this._initSync(control, field, config);
            }

            if (config.value !== null) {
                this._triggerPrice(control);
            }
        },

        /**
         * Creates the field for any quantity.
         *
         * @param {String} optionId
         *
         * @return {jQuery}
         * @private
         */
        _createInput: function (optionId) {
            return $('<input>', {
                type: 'number',
                name: 'options_qty[' + optionId + ']',
                id: 'options_qty_' + optionId,
                class: 'input-text qty product-option-qty',
                value: 1,
                title: $t('Qty'),
                min: 0,
                step: 'any',
                'data-validate': JSON.stringify({'required-number': true, 'validate-zero-or-greater': true})
            });
        },

        /**
         * Creates the list with the given quantities.
         *
         * @param {String} optionId
         * @param {Object[]} steps
         *
         * @return {jQuery}
         * @private
         */
        _createSelect: function (optionId, steps) {
            return $('<select>', {
                name: 'options_qty[' + optionId + ']',
                id: 'options_qty_' + optionId,
                class: 'admin__control-select product-option-qty',
                title: $t('Qty')
            }).append(_.map(steps, function (step) {
                return $('<option>', {value: step.value, text: step.label});
            }));
        },

        /**
         * Creates the element with the label and the field.
         *
         * @param {jQuery} field
         * @param {QtyConfig} config
         *
         * @return {jQuery}
         * @private
         */
        _createWrapper: function (field, config) {
            const label = $('<label>', {class: 'label', for: field.attr('id')}).append($('<span>', {text: $t('Qty')}));

            return $('<div>', {class: 'field qty' + (config.unit ? ' unit' : '')}).append(
                label,
                $('<div>', {class: 'control'}).append(field)
            );
        },

        /**
         * Shows the list with Select2.
         *
         * @param {jQuery} field
         *
         * @private
         */
        _initSelect2: function (field) {
            if (!field.is('select')) {
                return;
            }

            field.select2({
                dropdownParent: field.parent(),
                dropdownCssClass: 'product-option-qty',
                minimumResultsForSearch: Infinity,
                width: 'auto',
                templateSelection: function (selection) {
                    const unitPrice = field.data('unitPrice');

                    return unitPrice ? selection.text + ' (' + unitPrice + ')' : selection.text;
                }
            });
        },

        /**
         * Uses the quantity of the product until the customer selects another one for the option.
         *
         * @param {jQuery} control
         * @param {jQuery} field
         * @param {QtyConfig} config
         *
         * @private
         */
        _initSync: function (control, field, config) {
            const self = this,
                productQty = $(this.options.productQtySelector);
            let isSynchronized = config.value === null || config.value === parseFloat(productQty.val());

            /** Takes over the quantity of the product. */
            function synchronize() {
                const value = parseFloat(productQty.val());

                if (isSynchronized && value > 0 && self._setValue(field, {steps: config.steps, value: value})) {
                    field.trigger('change.select2');
                    self._updateOption(control, field);
                }
            }

            field.on('input change', function () {
                isSynchronized = false;
            });

            productQty.on('input change', synchronize);

            if (config.value === null) {
                synchronize();
            }
        },

        /**
         * Sets the quantity if the option offers it.
         *
         * @param {jQuery} field
         * @param {QtyConfig} config
         *
         * @return {Boolean}
         * @private
         */
        _setValue: function (field, config) {
            const isOffered = !config.steps || _.some(config.steps, function (step) {
                return step.value === config.value;
            });

            if (isOffered) {
                field.val(String(config.value));
            }

            return isOffered;
        },

        /**
         * Updates the option and its price.
         *
         * @param {jQuery} control
         * @param {jQuery} field
         *
         * @private
         */
        _updateOption: function (control, field) {
            if (!field.data('isInitialized')) {
                field.data('isInitialized', true);
                control.trigger('catalog-option-qty-init', [field]);
            }

            this._updateState(control, field);

            this._triggerPrice(control);
        },

        /**
         * Updates the price of the option.
         *
         * @param {jQuery} control
         *
         * @private
         */
        _triggerPrice: function (control) {
            control.closest('div[data-option-id]').find('.product-custom-option').trigger('change');
        },

        /**
         * Marks options without a quantity.
         *
         * @param {jQuery} control
         * @param {jQuery} field
         *
         * @private
         */
        _updateState: function (control, field) {
            const hasQty = field.val() > 0;

            control.toggleClass('has-qty', hasQty).toggleClass('no-qty', !hasQty);
        },

        /**
         * Shows the price of one piece next to the quantity.
         *
         * @param {jQuery} field
         * @param {QtyConfig} config
         * @param {String} unitPrice
         *
         * @private
         */
        _showUnitPrice: function (field, config, unitPrice) {
            const wrapper = field.closest('.field.qty');

            if (!config.unit) {
                return;
            }

            if (config.select2 && config.steps) {
                field.data('unitPrice', unitPrice).trigger('change.select2');

                return;
            }

            wrapper.children('.unit-price-hint').remove();

            if (unitPrice) {
                wrapper.append($('<span>', {class: 'unit-price-hint', text: unitPrice}));
            }
        }
    });
});
