/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'underscore',
    'priceUtils',
    'mage/translate'
], function ($, _, utils, $t) {
    'use strict';

    return function (widget) {
        return $.widget('infrangible.priceOptions', widget, {
            _create: function () {
                this.qtyPrices = {};

                this._super();
            },

            /**
             * Uses the handler for options with a quantity. It gets the changes from the original handler, for example
             * the one for dates. The script for dates replaces all handlers, so the one for quantities is always set.
             *
             * @param {jQuery.Event} event
             *
             * @private
             */
            _onOptionChanged: function (event) {
                const element = $(event.target),
                    role = element.data('role');

                this.options.optionHandlers.qty = this._getQtyChanges.bind(this);

                if (role !== 'qty' && this._getQtyField(utils.findOptionId(element[0])).length) {
                    element.data('qtyRole', role).data('role', 'qty');
                }

                this._super(event);
            },

            /**
             * Multiplies the prices with the quantity. The price of one piece stays available as "orgAmount", because
             * other modules need it.
             *
             * @param {jQuery} element
             * @param {Object} optionConfig
             *
             * @return {Object}
             * @private
             */
            _getQtyChanges: function (element, optionConfig) {
                const optionId = utils.findOptionId(element[0]),
                    qty = Math.max(0, parseFloat(this._getQtyField(optionId).val()) || 0),
                    handler = this.options.optionHandlers[element.data('qtyRole')],
                    originalChanges = handler instanceof Function ?
                        handler(element, optionConfig, this) :
                        this.getOptionValue(element, optionConfig),
                    changes = _.mapObject(originalChanges, function (prices) {
                        return _.mapObject(prices, function (price) {
                            return _.extend({}, price, {amount: price.amount * qty, orgAmount: price.amount});
                        });
                    });

                this.qtyPrices[optionId] = _.extend({}, this.qtyPrices[optionId], changes);
                this._showQtyPrice(optionId);

                return changes;
            },

            /**
             * Returns the field with the quantity of an option.
             *
             * @param {(String|undefined)} optionId
             *
             * @return {jQuery}
             * @private
             */
            _getQtyField: function (optionId) {
                return $('#options_qty_' + optionId);
            },

            /**
             * Shows the price of the selection and of one piece.
             *
             * @param {String} optionId
             *
             * @private
             */
            _showQtyPrice: function (optionId) {
                const field = this._getQtyField(optionId),
                    control = field.closest('.field.qty').parent(),
                    sum = _.reduce(this.qtyPrices[optionId], function (result, prices) {
                        const price = prices.finalPrice || {amount: 0, orgAmount: 0};

                        return {total: result.total + price.amount, unit: result.unit + price.orgAmount};
                    }, {total: 0, unit: 0});

                control.children('.product-option-qty-price').remove();

                if (sum.total > 0) {
                    control.append(this._createPrice(sum.total));
                }

                field.trigger('catalog-option-unit-price', [
                    sum.total > 0 ? this._format(sum.unit) + ' / ' + $t('piece') : ''
                ]);
            },

            /**
             * Creates the element with the price of the selection.
             *
             * @param {Number} amount
             *
             * @return {jQuery}
             * @private
             */
            _createPrice: function (amount) {
                const price = $('<span>', {class: 'price', text: this._format(amount)}),
                    wrapper = $('<span>', {class: 'price-wrapper'}).append(price),
                    container = $('<span>', {class: 'price-container price-option_price'}).append(wrapper);

                return $('<div>', {class: 'product-option-qty-price'}).append(
                    $('<label>', {class: 'label', text: $t('Your selection')}),
                    container
                );
            },

            /**
             * Formats a price.
             *
             * @param {Number} amount
             *
             * @return {String}
             * @private
             */
            _format: function (amount) {
                return utils.formatPriceLocale(amount, this.options.priceFormat, false);
            }
        });
    };
});
