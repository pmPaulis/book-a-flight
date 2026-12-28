---
name: pm4-translations
description: >-
  PM4 strings via package-translations: languages, translatables, platform JSON,
  screen/process/dashboard/menu runtime overlay, Admin Translations UI—not layout
  or FlowGenie.
---

# PM4 Translations

**Translations** (`processmaker/package-translations`) store localized text for **screens**, **processes** (aggregated screen strings), **dashboards**, **menus**, and **platform** JSON language files. At runtime, core `ScreenTranslation` overlays `translatables` rows onto published screen config by matching **source English strings as keys**.

Requires `package-translations` installed and enabled on the instance. Do not change screen English copy and translations in the same task unless the user asked to re-key strings.

References: [asset-map.md](asset-map.md) (API and UI), [translatable-schema.md](translatable-schema.md) (keys and storage), [lookup.md](lookup.md) (ids and language codes), [verify.md](verify.md) (checks). Examples: [examples/](examples/).

User docs: [Translations](https://docs.processmaker.com/docs/translations). Where they disagree with these files on API paths and key semantics, trust these files (checked against `package-translations` and core `ProcessMaker/ProcessTranslations`).

## Not this skill

| User wants | Use instead |
|------------|-------------|
| Add controls, layout, watchers, or publish a screen | [pm4-screen](../pm4-screen/SKILL.md) |
| Form Task assignment or task labels in BPMN only | [pm4-form-manual-task](../pm4-form-manual-task/SKILL.md) |
| Dashboard DISPLAY screen design or home page | [pm4-dashboard](../pm4-dashboard/SKILL.md) |
| Dynamic UI menu links | [pm4-menu](../pm4-menu/SKILL.md) |
| Mustache/FEEL in visibility or routing | [pm4-expressions](../pm4-expressions/SKILL.md) |
| FlowGenie instructions, history, or BPMN AI service task | [pm4-flow-genie](../pm4-flow-genie/SKILL.md) |
| Admin **Translate with AI** (`package-ai/language-translation-strings`) | This skill (persistence is still `translatables` / platform APIs) |
| PM3 import fails with missing language package | [pm3-pm4-migration](../pm3-pm4-migration/SKILL.md) + finding [pm3-migration-import-translations-package](../../knowledge/findings/pm3-migration-import-translations-package.md) |
| Generic 422 / PMQL / pagination | [pm-api-contracts](../pm-api-contracts/SKILL.md) |

## Before changing anything

Ask only if missing:

1. **Scope** — platform strings, one screen, whole process, dashboard, or menu.
2. **Language** — target `code` (for example `es`, `fr`); must be **installed** (`languages.installed = true`).
3. **Source language** — design-time keys are the English (or published) strings in screen config; changing a label in Screen Builder creates a new key and drops the old translation row.
4. **Method** — Admin UI (`/admin/translations/...`), REST on `translatables` / `translations`, or verify runtime only.
5. **Anonymous web entry** — whether the process needs **Default Anon Language** for that locale (Processes tab in Admin Translations).

Look up process, screen, dashboard, menu, and language codes ([lookup.md](lookup.md)). **Never invent translatable ids or language codes.**

## Required (every asset translation)

1. **`package-translations` enabled** — runtime overlay and Admin UI are no-ops without it.
2. **Language installed** — `POST /api/1.0/languages/{language}/install` (permission `create-languages`) before editing target strings.
3. **Published screen** — tasks and dashboards read the **latest published** screen version, then apply translations for the resolved user/browser language (`ProcessMaker/ProcessTranslations/TranslationManager` in core).
4. **Keys match source text** — map entries use the exact source string (label, helper, placeholder, select option `content`, FormHtmlViewer `content`); see [translatable-schema.md](translatable-schema.md).
5. **Permissions** — `view-translations` to read; `edit-translations` to save `translatables` or platform lines; `create-languages` / `delete-languages` for install lifecycle.

## Workflow

```
- [ ] 1. Confirm package-translations is installed; list installed languages (GET /languages?onlyInstalled=1)
- [ ] 2. Resolve asset ids (process, screen, dashboard, menu) and target language code
- [ ] 3. For screens: ensure English/published strings are final (pm4-screen) before translating
- [ ] 4. Load strings: GET /translations/processes/{process}/{language} or GET /translations/screens/{screen}/{language} (or Admin UI)
- [ ] 5. Save translations: PUT /translatables/{id} (merge translations JSON) or PUT /translations/{language}/{key} for platform
- [ ] 6. Optional: POST /screens/{id}/translate/{language} to preview overlay with sample inputData
- [ ] 7. Static verify (verify.md). Run a live task in the target locale only when asked
```

## Translate with AI (UI only)

Admin Translations exposes **Translate with AI** when `package-ai` is installed. It calls `POST /api/1.0/package-ai/language-translation-strings` with selected source strings; results still persist through the same `translatables` / platform save paths. Do not call package-ai for translation unless the user asked or you are mirroring that UI flow.

## Done when (static)

```
- [ ] Target language is installed
- [ ] Each edited key equals the current source string in published screen config (or platform JSON key)
- [ ] PUT translatables merges into existing translations (do not wipe unrelated keys)
- [ ] Process scope: nested screens and web_entry / interstitial screens are included when listed under GET .../processes/...
- [ ] User language or anonymous web-entry default resolves to the intended code at runtime
```

When moving assets between instances, export/import processes and screens with their dependent packages; re-check `translatables` rows and installed languages on the target instance.