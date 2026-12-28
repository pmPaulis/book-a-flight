# Lookup instance ids and language codes

Auth: Bearer token or session. Query contracts: [pm-api-contracts](../pm-api-contracts/SKILL.md).

## Installed languages

```
GET /api/1.0/languages?onlyInstalled=1&per_page=50
GET /api/1.0/languages/{code}
```

Use the row `code` in API paths (`es`, not `Spanish`). Install before translating:

```
POST /api/1.0/languages/{code}/install
```

## Process (aggregate screen strings)

```
GET /api/1.0/processes?filter=Leave Request&per_page=15
GET /api/1.0/translations/processes/{processId}/{languageCode}
```

Pick the process whose name matches; use numeric `id`.

## Screen (single asset)

```
GET /api/1.0/screens?filter=Intake&per_page=15
GET /api/1.0/translations/screens/{screenId}/{languageCode}
GET /api/1.0/translatables/{translatableId}
```

Listing endpoints return translatable metadata including `id` for `PUT translatables/{id}`.

Short-name `entity-translation` only resolves `ProcessMaker\Models\{Ucfirst(entityType)}` (works for `screen`, not `menu` or `dashboard`). Prefer the scoped list endpoints above. For menus, use `GET .../translations/menus/{menuId}/{language}` or FQCN `ProcessMaker\Package\PackageDynamicUI\Models\Menu` in `entity-translation` if needed.

```
GET /api/1.0/entity-translation/screen/{screenId}/{languageCode}
```

## Dashboard and menu (`package-dynamic-ui`)

```
GET /api/1.0/dynamic-ui/dashboards?filter=Sales&per_page=15
GET /api/1.0/translations/dashboards/{dashboardId}/{languageCode}

GET /api/1.0/dynamic-ui/menus?per_page=15
GET /api/1.0/translations/menus/{menuId}/{languageCode}
```

## Platform namespace

```
GET /api/1.0/translations/{languageCode}?filter=Login&per_page=20
GET /api/1.0/translations/platform/{languageCode}
```

URL-encode keys that contain spaces or slashes in `GET/PUT .../translations/{language}/{key}`.

## User locale (runtime check)

```
GET /api/1.0/users/{id}
```

Field `language` must match an installed code for overlay to apply beyond browser default.