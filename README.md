# Infrangible Catalog Product Option Code

Adds a code to custom options and their values. The codes are stored with ordered items and returned by the order API,
so that ERP, production and other systems can identify the options independently of their titles.

## Behavior

- The custom options in the product form have a field **Code**, and so do the values of options with selectable values
  (drop-down, radio buttons, checkboxes, multiple select).
- When an order is placed, the codes of the options and of the selected values are stored with the order item as
  `option_code` and `option_value_code`. If several values are selected, their codes are separated by commas, in the
  same order as the IDs in `option_value`; values without a code are left out. Codes should therefore not have commas.
- Later changes of the codes do not change existing orders.

## Order API

`GET /V1/orders` and `GET /V1/orders/:id` return the codes and labels as extension attributes of the custom options:

```json
{
    "option_id": "2",
    "option_value": "3,4",
    "extension_attributes": {
        "option_code": "EXTRAS",
        "option_label": "Extras",
        "option_value_code": "BOW,CARD",
        "option_value_label": "Bow, Card"
    }
}
```

Attributes without a value are left out. The code and the label of the value are only returned for options with
selectable values; other modules can add their option types with the argument `valueTypes` of
`Infrangible\CatalogProductOptionCode\Helper\Data` in `di.xml`.

## Hyvä

The module works with Luma and with the Hyvä theme; no companion module is needed.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-code
bin/magento module:enable Infrangible_CatalogProductOptionCode
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Catalog Product Option Code is licensed under the MIT License - see the LICENSE file for details.
