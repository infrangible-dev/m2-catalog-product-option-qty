# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-catalog-product-option` 2.0, `infrangible/m2-catalog-product-option-wrapper` 2.0,
  `infrangible/m2-core` 5.0, `infrangible/m2-foundation` 3.0 and `infrangible/m2-select2` 2.0.
- Quantities that are not a number or not part of the "Qty Steps" are rejected.
- `Helper\Data` only prepares the settings for the product page. `Model\OrderOptionQty` adds the quantities to orders.
- The text "QtyItem" is now "piece"; own translations need to be changed.

### Fixed

- Editing an item of the cart reset the quantities of all options.
- Adding a product with a freely entered quantity caused a script error, so the page was reloaded.
- A required option with the quantity 0 was added to the cart without the option, which blocked the checkout.
- Quantities with decimals were shown without them, for example "1 x" for 1.5, and quantities below 1 not at all.
- A quantity that is not a number caused an error page.
- Orders showed text options without the quantity.
- Loading an order without shipping data wrote a warning.
- The price of one piece was not visible in lists with Select2.
- Options with a date had no quantity.
- `composer.json` did not require all used packages.

### Changed

- The columns are declared in `db_schema.xml`, and the settings are kept.
- The script is only loaded for products with a quantity for an option.

### Added

- Translations into 24 languages and regions.
- Unit tests.
