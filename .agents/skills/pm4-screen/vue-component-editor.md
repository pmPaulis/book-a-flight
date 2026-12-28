# Vue Component Editor (default for FORM and DISPLAY)

**Default for every new FORM/DISPLAY screen and every rewrite/refactor of an existing one:** the main UI is Screen Builder's **Vue component Editor** under Content Fields (`component: "VueRenderPreview"`), with a thin `templateVue` mount of a Vue component. The component itself lives in the package generated from `package-skeleton`.

Aligned with ProcessMaker core MCP skills `screen-creation-rules`, `screen-vue-fields`, `screen-refactor-parity`.

## Scope

| Case | Rule |
|------|------|
| New FORM or DISPLAY | Vue Component Editor is **mandatory** |
| Rewrite, redesign, "make it nicer", or any structural change to an existing FORM/DISPLAY | Vue Component Editor is **mandatory**; follow [refactor-parity.md](refactor-parity.md) and [vue-domain-fields.md](vue-domain-fields.md) |
| Small edit to an existing screen (add or change a field, rename a label) | Keep the screen's current structure and control: add a native control to a native screen, or edit the Vue component of a Vue screen. Do not convert unless asked, including [screens saved with the plugin control](#screens-saved-with-the-plugin-control) |
| DISPLAY screen used by a dashboard | Use the Vue mount for the main layout. Native `SavedSearchChart` controls may sit beside it |
| EMAIL and CONVERSATIONAL | Out of scope here; [screen-types.md](screen-types.md) |
| Traditional Screen Builder tree (native controls + screen `custom_css` / `watchers` / `computed`) | **Only** when the user **explicitly** asks for traditional / native Screen Builder controls — see [Traditional opt-in](#traditional-screen-builder-opt-in) |

**DISPLAY prerequisite.** The core control is registered for DISPLAY screens only by the core `typeDisplay.js`. On an instance without that change, the Vue Component Editor appears only on FORM screens, so a DISPLAY screen built with `VueRenderPreview` cannot be designed there. Before you build a DISPLAY screen, open the screen in Designer and confirm that Content Fields lists the Vue component Editor for DISPLAY (see [verify.md](verify.md)). If it does not, stop and tell the user.

If the generated package or the control is missing, **stop and tell the user**. Do not fall back to a native layout silently.

## Hybrid pages are invalid

A FORM/DISPLAY page that mixes `VueRenderPreview` with native Screen Builder controls (`FormInput`, `FormSelectList`, `FormHtmlViewer`, `FormTextArea`, …) as the main UX is **wrong**. So is a native-only page created because Vue registration was hard or `validate-screen` only warned `prefer_vue_component_editor`.

| Allowed on a Vue FORM/DISPLAY page | Not allowed |
|------------------------------------|-------------|
| One `VueRenderPreview` | Native fields next to the Vue mount |
| Optional thin Submit `FormButton` if the SFC does not call `submit` | Native layout as a “temporary” stand-in |
| Renderer-height-only `custom_css` stub | Screen-level form CSS / calcs / watchers for the form UI |

Order of work when the UI does not exist yet: **design source** ([design-system.md](design-system.md) when MCP lists custom design skills and Figma/tokens were not given) → **SFC → catalog (`public-screen-components.json`) → global registration → build/publish → then** `create-screen` / `update-screen` with the Vue mount only.

## The rule

1. `page.items` holds one `VueRenderPreview` that mounts one (or a few) named Vue components — **nothing else** except an optional thin Submit `FormButton`.
2. `templateVue` is a **thin mount**: e.g. `<PetRegistrationForm v-model="data" :submit="submit" />`.
3. All layout, fields, copy, **CSS**, interactivity, **calcs**, and **watcher-equivalent** calls live **inside that Vue component**, not in `templateVue` and not in screen-level `custom_css` / `computed` / `watchers` (except the optional full-height stub below).
4. Native controls (`FormInput`, `FormSelectList`, `FormHtmlViewer`, …) are not the primary layout and must not share the page with the Vue mount. A submit `FormButton` is acceptable only when the Vue component does not own submit.
5. Every tag in `templateVue` must be [registered globally](#how-a-component-becomes-available) under that exact name.

Good:

```html
<PetRegistrationForm v-model="data" :submit="submit" :configuration="configuration" />
```

Bad: a `<div>` with headings, inputs, selects, and styles inside `templateVue`. If `templateVue` grows past a mount tag and a trivial wrapper, move that markup into a Vue component.

## Styles, calcs, and watchers (inside the SFC)

| Concern | Vue path (default) | Traditional path (opt-in only) |
|---------|--------------------|--------------------------------|
| CSS | Scoped / component styles in the SFC; tenant Light/Dark via [design-system.md](design-system.md#sfc-theme-contract-light-or-dark) (`data-theme` + shared token file + `var(--color-*)`) | Screen `custom_css` |
| Calculated properties | Vue `computed` / methods; write to `data` when needed | Screen `computed` column |
| Script / Data Connector side effects | Call from Vue (`POST scripts/execute/{id}` sync, Collections, connectors) | Screen `watchers` column |

On create/update for Vue screens send `computed: []` and `watchers: []` (never `null`). Copying SB calc/watcher JSON onto a Vue-only screen does **nothing** — see [refactor-parity.md](refactor-parity.md#why-computed-and-watchers-do-not-run-on-a-vue-only-screen).

Domain fields (upload, catalog select, signature): [vue-domain-fields.md](vue-domain-fields.md).

## Traditional Screen Builder opt-in

Use native Screen Builder controls, screen-level `custom_css`, `watchers`, and `computed` **only** when the user clearly asks for that (e.g. "traditional Screen Builder", "native controls", "keep SB watchers/calcs/CSS").

When they do:

1. Follow [controls.md](controls.md), [watchers.md](watchers.md), [config-schema.md](config-schema.md).
2. Clone controls from a Designer-saved screen; keep `inspector`.
3. Do **not** silently mix a Vue mount with a full native form as the main UX.

If the request is ambiguous, use the Vue Component Editor path.

## How the control runs

- `templateVue` is compiled as a Vue 2 template string.
- `handlerVue` is a function body that **must `return { ... }`**. The renderer keeps only `data()`, `methods`, `computed`, `watch`, and `components`. `created()`, `mounted()`, `mixins`, and other options are **ignored**.
- Request data is injected as `data` (same object as Screen Builder transient data).
- Tags resolve from global registration, or from `handlerVue.components`. The control has **no** `config.components` list.
- `submit()` is available to the mounted component.
- `getData()` returns the current transient data and `updateTransientData(value)` merges values into it.

Initialize missing request fields in `data()` by mutating `getData()` and return only local state. Do not return a `data` key, because it would replace the injected transient-data reference:

```js
return {
  data() {
    const transientData = this.getData();
    if (transientData.petName === undefined) {
      this.$set(transientData, 'petName', '');
    }
    return {};
  },
};
```

## Control shape

```json
{
  "component": "VueRenderPreview",
  "editor-component": "VueRenderEditor",
  "editor-control": "VueRenderPreview",
  "label": "Vue component Editor",
  "inspector": [],
  "config": {
    "icon": "fas fa-pencil-ruler",
    "interactive": true,
    "componentName": "PetRegistrationForm",
    "templateVue": "<PetRegistrationForm v-model=\"data\" :submit=\"submit\" />",
    "handlerVue": "return {};",
    "renderVarHtml": null,
    "ignoreMustache": true
  }
}
```

Shape only — full body: [examples/vue-component-form.json](examples/vue-component-form.json).

| Field | Purpose |
|-------|---------|
| `componentName` | Inspector / docs label; runtime uses the tag in `templateVue` |
| `templateVue` | Thin Vue 2 template mounting registered tags |
| `handlerVue` | Trusted body that must `return`; only the options listed above. No UI markup |
| `ignoreMustache` | Keep `true` |
| `interactive` | Keep `true` |

`data` is request data. Bind with `v-model` / props. Signed-in user: `this.data._user` or `ProcessMaker.user`, not `this._user`.

## How a component becomes available

A `.vue` file on disk is not enough. In the generated package:

1. **Catalog**: append `{ "name": "YourForm", "key": "@/projects/{camelSlug}/{screenFolder}/YourForm.vue" }` to `resources/js/designer/public-screen-components.json`. Parent children: nested `components` **and** top-level rows.
2. **Global registration**: the Screen Builder entry scripts (`resources/js/designer/screen-builder-form-components.js` and `screen-builder-display-components.js`) must register each catalog component with `Vue.component(name, …)`. Current `package-skeleton` does this with `registerCatalogGlobally(Vue)`.
3. **Build** (generated package root): `npm run prod`.
4. **Publish** (`processmaker`): `php artisan vendor:publish --tag={package-name} --force`. PM serves `public/vendor/processmaker/packages/{package-name}/`.
5. Hard-refresh Screen Builder.

Global names are shared by every plugin and by Screen Builder, so **each component name must be unique**. A name already taken is not replaced; the browser console logs a warning.

### Existing plugins without global registration

If neither entry script registers the catalog (and the package does not already register its components with `Vue.component`), add this to **both** entry scripts before creating the screen, or the tag renders blank:

```js
import { ensureScreenComponentRegistry, resolveCustomComponents } from '../componentsDesigner/customComponents';
import catalog from './public-screen-components.json';

ensureScreenComponentRegistry();
catalog.forEach(({ name, key }) => {
  if (!Vue.options.components[name]) {
    Vue.component(name, resolveCustomComponents([{ name, key }])[name]);
  }
});
```

1. **Reuse first.** `GET /api/1.0/screens/{id}` on a similar screen; copy `templateVue` and `handlerVue`.
2. If the UI does not exist, **create the Vue component first** (the steps above), then the screen. Do not ship UI as inline `templateVue` while waiting.
3. The Screens API stores screens only. Component source lives outside screen JSON.

## Generated package components (where SFCs live)

A package generated from `package-skeleton` holds several projects; each project is one process. SFCs live in **that** package:

`shared` and `components` are literal directory names. Example (`pet-adoption` / registration screen):

```text
resources/js/projects/
├── shared/                          # package-wide, only when 2+ projects use it
└── petAdoption/
    ├── shared/components/           # only when 2+ screens of this project use it
    └── registration/
        ├── PetRegistrationForm.vue
        └── components/              # local children, only when one exists
            └── PetRegistrationHeader.vue
```

- Create `components/`, `composables/`, or `styles/` only when a file goes inside. Do not scaffold empty folders.
- Never create a directory named `{components}` or `{shared}`. On zsh, `mkdir {components}` does not expand and the braces become part of the name.
- Start a component in its screen folder; promote it to `{camelSlug}/shared/` when a second screen of the project needs it, and to `projects/shared/` when a second project needs it. Never import another project's screen folder.

Register, build, and publish each new component as described in [How a component becomes available](#how-a-component-becomes-available) before calling the screen done. A successful `POST` without that is incomplete. Full rules live in the project instructions (`get-project-context`) and in the generated package's `ai-docs/screen-builder.md`.

## Screens saved with the plugin control

Older screens use the generated package's own control. Do not use it for new screens or full rewrites. On a small edit, keep it and its fields:

| Screen Builder control (new screens) | Plugin control (existing screens only) |
|---------------------|--------------------------------------------------|
| `VueRenderPreview` / `VueRenderEditor` | `VueComponentRenderTemplate` / `VueComponentEditor` |
| `templateVue` | `contentVue` |
| Global registration | `config.components` (`{ name, key }`) |
| `handlerVue`: `data`, `methods`, `computed`, `watch`, `components` | `handlerVue`: any mixin option, including `created()` |

**Refactors:** A successful `update-screen` with `computed: []` and `watchers: []` is still **incomplete** until [refactor-parity.md#refactor-completion-gate-blocking](refactor-parity.md#refactor-completion-gate-blocking) passes (parity trace, watcher UI + script, presets per branch). Do not move to the next screen in a batch until Gate C is green for the current id.

## Authoring rules

- Vue 2 Options API in `handlerVue`: no `<script setup>`, no TypeScript.
- Keep `handlerVue` thin: init `data`, small helpers, submit bridge. No lifecycle hooks or `mixins`; the renderer discards them.
- No secrets, tokens, or tenant credentials in `templateVue`, `handlerVue`, or component source. Call backend scripts for secret-bearing work.
- **Images / GIFs from Public Files:** bind URLs in `data` (e.g. `loadingGifSrc: '/public-files/bge/loading-egg.gif'`), never `import` multi‑MB binaries into the Vite bundle. Root-relative `/public-files/...` only works when Media exists on **this** instance — `HEAD` the URL before shipping; if the original screen used an absolute tenant host, do not strip it without seeding Media. Details: [refactor-parity.md](refactor-parity.md#static-assets-public-files-and-images).

## Config safety

- Every control in `page.items` needs `"inspector": []` (or a real inspector). Omitting it crashes Screen Builder (`item.inspector.forEach`).
- Pages carry `"items": []` even when empty.
- Send `"computed": []` and `"watchers": []`, never `null`.
- Prefer `custom_css: null`. Optional **renderer height only** (not form styling — that belongs in the SFC):

```css
[data-cy="screen-renderer"] { height: 100%; }
[data-cy="screen-renderer"] > div,
[data-cy="screen-renderer"] > div > div,
[data-cy="screen-renderer"] > div > div > div { height: 100%; }
```

## Validate before save

Prefer MCP `validate-screen` (or equivalent checks) before create/update. Hard errors include empty `FormSelectList` `optionsList`, incomplete Vue wiring (`vue_template_missing` on `VueRenderPreview`; `vue_content_missing`, `vue_components_missing` on the plugin control). A new or larger FORM (more than 5 controls) built only with native SB controls should warn (`prefer_vue_component_editor`) unless traditional opt-in was explicit. An edit to a stored native screen (`id` passed) or a native FORM of 5 controls or fewer returns `info` instead; see [SKILL.md](SKILL.md#vue-component-editor-rule-default).

**MCP agents:** if `validate-screen` returns `prefer_vue_component_editor` and the user did **not** ask for traditional Screen Builder, do **not** call `create-screen` / `update-screen` with that config. Create/register the Vue SFC (this file), then re-validate. Put the SFC under `resources/js/projects/{camelSlug}/` in the generated package, add its `public-screen-components.json` row, check global registration, build, publish, then mount.

## Check

```
- [ ] Type is FORM or DISPLAY; control is VueRenderPreview with "inspector": []
- [ ] page.items has the Vue mount only (plus thin submit FormButton if needed) — no FormInput/FormSelectList/FormHtmlViewer siblings
- [ ] templateVue is a short mount of named tags; no page of markup; no config.components
- [ ] Styles, calcs, and script/connector logic live in the Vue SFC
- [ ] handlerVue starts with "return" and uses only data/methods/computed/watch/components; ignoreMustache is true
- [ ] Every tag is registered globally under a unique name
- [ ] New components are in public-screen-components.json, built, and published before the screen is saved
- [ ] Multi-option selects use a seeded Collection; uploads/signatures work inside the component
- [ ] Dashboard DISPLAY screens may add native SavedSearchChart controls; other native fields are not the primary layout
- [ ] computed and watchers are []; preview_presets cover UI cases (preview-presets.md); Screen Builder preview renders the component
- [ ] Did not use native SB as a fallback for missing Vue registration
- [ ] Traditional SB path used only when the user explicitly asked for it
- [ ] Any `/public-files/...` (or absolute Public Files) URL used in the SFC returns 200 on the current APP_URL; large assets are URL-bound, not Vite-imported
- [ ] If a tenant Light/Dark skill was chosen: root `data-theme` matches; shared token CSS imported; no hardcoded opposite-theme shell colors (DISPLAY summaries count too)
```
