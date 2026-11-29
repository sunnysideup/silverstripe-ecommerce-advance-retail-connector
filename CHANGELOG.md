# Changelog

## [Unreleased] — from ff4d357 to 010fb21 (2026-11-29)

### Added
- Sending orders to Advance Retail (AR) is now guarded by an `enabled` setting on the "send order to Advance Retail" order step. It is **off by default**, so the step does nothing until a site turns it on.
- If an order cannot be pushed to AR, the admin email address now gets an alert. It tells the admin to check AR before resending, because the order may already be there.
- Orders sent to AR now carry "Website order #<id>" in their notes, so staff can find out whether AR already holds an order.
- The AR connector now keeps the last raw and decoded API response. This lets callers read replies that are a bare value, such as an integer order id.
- The test controller has a new `allow_writes_when_not_live` setting (default `false`).

### Changed
- Creating an order is now safer against duplicates. It takes a database lock per order, re-reads the stored AR order id straight from the database, and saves the new id immediately.
- AR order ids and customer ids are now recognised when the API replies with a bare integer or numeric string. Previously these replies were treated as invalid and the id was lost.
- The customer and order creation methods now return an integer id on success. The status log records clearer notes and an error message when something fails.
- The order step can no longer be blocked by an unexpected error while sending to AR. Errors are caught and recorded instead.
- The test controller's `createorder` and `createcustomer` actions now:
  - work only on the live site, unless the new setting is switched on;
  - require a POST with a valid security token;
  - show a confirmation form first.
- Composer requirements now point to `sunnysideup/ecommerce` and `sunnysideup/flush` at `5.x-dev`, instead of `*` and `dev-master`. This aligns them with Silverstripe 5.

### Fixed
- Orders with no GST modifier (for example tax-free orders) no longer cause an error when tax is calculated. Tax is sent as 0.
- Cached stock responses that are `null` are now recognised as cached. Previously the same request was repeated.
- Product codes are trimmed before price lookups.
- The stock configuration lookup now uses the correct `config()` method.
- Error output and test controller results are now HTML-escaped, which fixes an XSS risk when they are shown on a web page.
- Customer lookup by email in the test controller no longer accepts a non-string value, and the email is escaped in the header.
- Unused imports and small formatting or typo issues were cleaned up.

### Security
- Debug and error output is now escaped.
- Test-controller write actions are protected by a CSRF token, a POST requirement and a live-only restriction.

### Dependencies
- `sunnysideup/ecommerce`: `*` -> `5.x-dev`
- `sunnysideup/flush`: `dev-master` -> `5.x-dev`
- No major version bumps in other packages.

### ⚠️ Review carefully
- **Behaviour change:** the order step is now disabled by default. Orders will stop being sent to AR after deploy unless `OrderStepSendOrderToAdvanceRetail.enabled` is set to `true` in config.
- **Order creation (AR integration):** it now uses a database lock and raw SQL updates to `AdvanceRetailOrderID`. The lock only works on databases that support it. If it is unsupported, the lock is skipped.
- **Changed return types:** `createCustomer` and `createOrder` now return integer ids. Any code that expects an array or string may need updating.
- **Emails:** failure alerts are sent to `Email.admin_email`. Check that this is set correctly and that the volume will be acceptable.
- **Order data sent to AR:** the notes field now starts with "Website order #<id>". The `customerOrderId` stays 0.
- **Test controller:** the write actions are blocked on non-live sites by default. Existing GET-based workflows will now show a confirmation form instead.
- **Dependencies:** the `5.x-dev` constraints are unstable dev branches, which may break installs on other versions.
