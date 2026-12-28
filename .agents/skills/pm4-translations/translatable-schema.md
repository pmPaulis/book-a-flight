# Translatable storage model

## `translatables` row

| Field | Notes |
|-------|-------|
| `translatable_type` | Eloquent class, e.g. `ProcessMaker\Models\Screen`, `ProcessMaker\Package\PackageDynamicUI\Models\Menu` |
| `translatable_id` | Integer asset id |
| `language_code` | ISO-style code (`en`, `es`, `fr`, …) or `DEFAULT` for key registry |
| `translations` | JSON object: **keys = source strings**, **values = translated text** (empty string = untranslated) |
| `translated_percentage` | Computed in UI; optional on API responses |

One row per `(type, id, language_code)`.

## How keys are built (screens)

On screen create/update, `ScreenObserver` extracts strings from published `config`:

| Control / field | Key source |
|-----------------|------------|
| Most controls | `config.label`, `config.helper`, `config.placeholder` |
| `FormSelectList` | Each option `content` |
| `FormHtmlViewer` | `config.content` (may include HTML; img tags can be hashed when listing for translation) |
| Skipped | `FormNestedScreen`, `FormImage`, empty or numeric-only strings |

Keys are the **exact** UTF-8 text in config. Whitespace and punctuation matter. Changing `"Invoice"` to `"Invoice number"` orphans the old key.

## Applying translations at runtime

`ScreenTranslation::searchTranslations` loads the row for `(screen_id, Screen::class, language)` and replaces matching properties in config when the current value **equals** the key.

Implications:

- Duplicate labels in one screen share one translation entry.
- Mustache in labels is evaluated **before** overlay when using `POST screens/{id}/translate/{language}` with `inputData`; stored keys are usually the pre-runtime design-time text.
- If no row exists for the language, config is returned unchanged (English/source).

## Platform strings

Platform entries use `Translation` model keys (often full English sentence or Laravel JSON key path). Stored on the `translations` disk and package `resources/lang/*.json`. Updated via `PUT translations/{language}/{key}` with `string` and optional `package` context—not via `translatables` unless mirrored in UI.

## Merging updates

`PUT translatables/{id}`:

```json
{
  "translations": {
    "Submit": "Enviar",
    "Comments": "Comentarios"
  }
}
```

Server merges into the existing object. Send only changed keys; omitting a key does not delete it. Removing stale keys happens when the screen observer reconciles `DEFAULT` after config changes.

## Process / dashboard / menu scope

- **Process** — `GET translations/processes/{process}/{language}` walks BPMN for `pm:screenRef`, interstitial screens, nested `pm:config.screenRef`, and `web_entry` screen ids; deduplicates screens. Each item is a **Screen** translatable (`translatable_type` = `ProcessMaker\Models\Screen`).
- **Dashboard** — `GET translations/dashboards/{dashboardId}/{language}` resolves `dashboard.screen_id`, then reads/writes the same **Screen** translatable as that DISPLAY screen. Use the `translatable_id` / row returned by the API, not the dashboard id, on `PUT translatables/{id}`.
- **Menu** — `GET translations/menus/{menuId}/{language}` uses `ProcessMaker\Package\PackageDynamicUI\Models\Menu` rows; keys are link `text` values.