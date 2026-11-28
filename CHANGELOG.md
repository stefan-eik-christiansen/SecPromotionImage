# Changelog

## [1.0.4] - 2026-11-28

- added: plugin icon

## [1.0.3] - 2026-08-29

- Fixes promotion images not being rendered in Offcanvas cart, cart page and checkout.
- Reads the media custom field through Shopware's translated custom-field accessor because `promotion.customFields` is a translated field in Shopware 6.6.
- Keeps a fallback to the non-translated custom-field value for compatibility.

## [1.0.2] - 2026-08-29

- Fixes plugin installation failing with `ClassNotFoundError` for `Shopware\Core\Framework\Kernel`.
- Uses the correct Shopware 6.6 kernel class `Shopware\Core\Kernel` for the database connection in plugin lifecycle hooks.

## [1.0.1] - 2026-08-29

- Fixes plugin installation failing with `ServiceNotFoundException` for `Sec\PromotionImage\Service\CustomFieldInstaller`.
- Creates the custom-field installer directly from Shopware core services during plugin lifecycle hooks because services of an inactive plugin are not available during initial installation.
- Removes the now unnecessary `CustomFieldInstaller` service registration.

## [1.0.0] - 2026-08-29

- Adds the custom field set "Promotion Image" / "Aktionsbild" to the Shopware promotion entity.
- Adds the media custom field "Promotion Image" / "Bild für Aktion".
- Uses the selected medium as the `cover` of promotion line items.
- Replaces Shopware's default promotion icon in the Offcanvas cart, cart and checkout with the configured image.
- Preserves the promotion image for delivery-discount placeholder line items.
- Persists the resulting `coverId` when the cart is converted to an order through Shopware's standard line-item conversion.
- Removes the custom field definition and stored values on uninstall when user data is not retained.
