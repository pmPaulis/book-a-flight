# Where things live

Paths relative to each repo: `processmaker` (core), `package-translations`, `package-dynamic-ui` (dashboards/menus), `screen-builder`.

Base URL for APIs: `/api/1.0` with `auth:api` (Bearer). Web uses session + permissions.

## Lookups

See [lookup.md](lookup.md).

## Languages API (`package-translations/routes/api.php`)

| Method + path | Permission | Purpose |
|---------------|------------|---------|
| `GET languages` | `view-translations` (auth) or public `GET` without auth on duplicate route | List; `filter`, `onlyInstalled`, `onlyNotInstalled`, `order_by`, `per_page` |
| `GET languages/{code}` | `view-translations` | Single language |
| `POST languages` | `edit-translations` | Create catalog row |
| `PUT languages/{language}` | `edit-translations` | Update metadata |
| `DELETE languages/{language}` | `reset-translations` | Remove |
| `POST languages/{language}/install` | `create-languages` | Mark installed, seed files |
| `PUT languages/{language}/uninstall` | `delete-languages` | Uninstall |

## Platform strings API (`Translation` model → `translations` disk + package JSON paths)

| Method + path | Permission | Purpose |
|---------------|------------|---------|
| `GET translations/{language}` | `view-translations` | List platform lines (`filter`, `order_by`, `all_records`) |
| `GET translations/{language}/{key}` | `view-translations` | One key; `include=all` returns related lines |
| `PUT translations/{language}/{key}` | `edit-translations` | Body: `string`, optional `package` |
| `DELETE translations` | `reset-translations` | Reset all languages |
| `DELETE translations/{language}` | `reset-translations` | Reset one language |

`PUT /translatables/manual-save` with `context.file` + `context.package` also writes platform strings from the Admin UI.

## Asset-scoped listing API

| Method + path | Permission | Purpose |
|---------------|------------|---------|
| `GET translations/screens/{language}` | `view-translations` | Many screens (listing) |
| `GET translations/screens/{screen}/{language}` | `view-translations` | One screen's translatable row + strings |
| `GET translations/processes/{process}/{language}` | `view-translations` | Screens linked from process BPMN (A/B alternatives) |
| `GET translations/dashboards/{dashboard}/{language}` | `view-translations` | Strings from the dashboard's `screen_id` (Screen translatable row) |
| `GET translations/menus/{menu}/{language}` | `view-translations` | Menu link labels |

## Translatables API (`translatables` table)

| Method + path | Permission | Purpose |
|---------------|------------|---------|
| `GET translatables/{id}` | `view-translations` | Row: `translatable_type`, `translatable_id`, `language_code`, `translations` object |
| `PUT translatables/{id}` | `edit-translations` | Body: `translations` partial merge into stored JSON; 204 |
| `PUT translatables/manual-save` | `edit-translations` | Admin inline save: `context.translatableId`, `context.language`, `key`, `string` |
| `GET entity-translation/{entityType}/{entityId}/{language}` | `view-translations` | Short name → `ProcessMaker\Models\{Type}`; menus need FQCN `ProcessMaker\Package\PackageDynamicUI\Models\Menu` |

`language_code` **`DEFAULT`** holds discovered keys with empty values when screens are published/updated (`ScreenObserver`).

## Core screen overlay (runtime preview)

| Method + path | Permission | Purpose |
|---------------|------------|---------|
| `POST screens/{id}/translate/{language}` | `edit-screens` | Body optional: `screenConfig`, `inputData` — evaluates Mustache then applies translations |

Implementation: `ProcessMaker/ProcessTranslations/ScreenTranslation.php` + `package-translations` `Translatable` model.

## Web Admin UI (`package-translations/routes/web.php`)

| Path | Permission | Page |
|------|------------|------|
| `/admin/translations` | `view-translations` | Language list |
| `/admin/translations/{key}/edit` | `view-translations` | Edit platform namespace |
| `/admin/translations/{language:code}/show` | `view-translations` | Strings workspace (Processes, Screens, Dashboards, Menus, Platform tabs) |

## Runtime language resolution (core)

`ProcessMaker/ProcessTranslations/TranslationManager.php`:

1. Explicit language argument (API translate, some resources).
2. Authenticated user `language`.
3. Anonymous web entry: cache key `LANGUAGE_ANON_WEBENTRY`.
4. Browser `Accept-Language` (first two chars), validated against **installed** languages; fallback `en`.

## Package install permissions

`package-translations:install` seeds: `view-translations`, `edit-translations`, `reset-translations`, `create-languages`, `delete-languages`.

Core also defines legacy `*-process-translations` permissions in migrations; the package installer removes duplicates from the Translations group—use the permissions above for Admin Translations.

## Related core / config

| Item | Location |
|------|----------|
| `hasPackage('package-translations')` guards | `ScreenTranslation`, `MenuTranslation`, `TranslationManager` |
| Translations filesystem disk | `config/filesystems.php` → `translations` |
| Sync vendor lang files | `php artisan processmaker:sync-package-translations` |
| OpenAI bulk process translation flag | `config/app.php` → `open_ai_process_translations` (enterprise UI; not required for manual/API translation) |