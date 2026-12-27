# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0.
- `option_value_label` in the order API is no longer escaped for HTML: `Red & Blue` instead of `Red &amp; Blue`.
- `option_value_code` can have several codes, separated by commas (see below).

### Fixed

- The order confirmation emails that are sent when an order is placed had an error message instead of their content.
- If several values of an option were selected (checkboxes, multiple select), none of their codes was stored with the
  order. All codes are stored now, for example `BOW,CARD`; values without a code are left out. Existing orders are not
  changed.
- The installation did not find the tables of the options if the database uses a table prefix.
- `composer.json` did not require `fewedev/base` and the used Magento modules.

### Changed

- The columns are declared in `etc/db_schema.xml` instead of `Setup/InstallSchema.php`; they and the existing codes are
  unchanged.
- The product form limits the codes to 255 characters, the size of the columns.

### Added

- Translations into 24 languages and regions.
- Unit tests.
