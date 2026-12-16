# Changelog

All notable changes to `sevenspan/laravel-whatsapp` will be documented in this file.

## v2.0.0 - 2026-12-16

### Changed
- Requires PHP 8.4+ and Laravel 13.
- Default Graph API version is now `v27.0`. `v14.0` expired on 17 Sep 2024.
- Config file renamed from `whatsApp.php` to `whatsapp.php`. The config key is now `whatsapp`, so `config('whatsapp.access_token')` works.
- Env names renamed: `ACCESS_TOKEN` → `WHATSAPP_ACCESS_TOKEN`, `FROM_PHONE_NUMBER_ID` → `WHATSAPP_FROM_PHONE_NUMBER_ID`, `SEPARATOR` → `WHATSAPP_SEPARATOR`.
- New publish tag `whatsapp-config`. The old `config` tag still works.
- `sendTemplateMessage()` now throws `InvalidArgumentException` when Meta returns an error. Before, it returned the error array.
- `getPhoneNumbers()` sends the access token in the `Authorization` header instead of the URL.
- The `$WhatsAppBusinessAccountId` parameter of `getPhoneNumbers()` is renamed to `$whatsAppBusinessAccountId`.
- Strict types, parameter types and return types on all classes.
- The service provider binds `WhatsAppInterface` as a singleton in `register()`. `app('WhatsApp')` still works.
- The facade accessor is now `protected` and has `@method` hints for IDE autocomplete.
- `CustomException` and `InvalidArgumentException` are now logged by Laravel (the empty `report()` method is removed). `InvalidArgumentException` uses the HTTP status from Meta as its code.

### Removed
- Support for PHP 7.x / 8.0 - 8.3 and Laravel versions before 13.
- The `InvalidConfig` exception and the config check that never ran.
- The Psalm CI check.

### Added
- Pest tests with Orchestra Testbench.

## v1.0.0 - 2022-07-11
- Initial release.
