# Infrangible Catalog Product Option Qty

Lets shoppers select a quantity for the custom options of a product, for example three extra batteries for a device.

## Features

- A quantity for each custom option, either as a number or as a list of given quantities.
- The price of the option is multiplied by the quantity, on the product page as well as in the cart and the order.
- The cart and the order show the quantity with the value, for example "3 x Battery".
- The quantity can follow the quantity of the product until the shopper selects another one.
- The price of one piece can be shown next to the quantity.
- The quantity is kept when an item of the cart is edited.
- The order API returns the quantity as extension attribute `qty` of the custom options.
- Works with the add-on products of `infrangible/m2-catalog-product-option-product`.

## Configuration

The settings are part of each option, in the section "Customizable Options" of a product:

| Setting | Effect |
|---|---|
| Qty | Adds the quantity to the option. |
| Qty Steps | The quantities to select, separated by commas, for example `1,2,5`. Without them, any number can be entered. |
| None Text | The first entry of the list, for not selecting a quantity. |
| Qty Sync | The quantity follows the quantity of the product. |
| Qty Select2 | Shows the list with Select2. |
| Qty Unit Price | Shows the price of one piece. |

## Good to know

- A quantity of 0 means that the option is not selected. Required options need a quantity above 0; for them, the
  "None Text" is only a placeholder such as "Please select".
- The quantities are also checked when the product is added to the cart, so only the ones of the list can be ordered.

## Hyvä

For stores with a Hyvä theme, install
[Infrangible Catalog Product Option Qty Hyvä](https://www.infrangible.dev/modules/catalog-product-option-qty-hyva)
(`infrangible/m2-catalog-product-option-qty-hyva`) as well.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-qty
bin/magento module:enable Infrangible_CatalogProductOptionQty
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Qty is licensed under the MIT License - see the LICENSE file for details.
