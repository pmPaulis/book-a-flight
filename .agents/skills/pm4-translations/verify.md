# Verification

Static checks only unless the user asked to run a task in another language.

## Package and language

```
- [ ] GET /api/1.0/languages?onlyInstalled=1 includes the target code
- [ ] Admin → Plugins shows package-translations enabled (or hasPackage in logs)
```

## Data shape

```
- [ ] GET translatables/{id} shows translations keys matching published screen labels (spot-check 3 keys)
- [ ] No translated value is empty for strings marked done in the work request
- [ ] After PUT, GET returns merged translations (unchanged keys preserved)
```

## Process coverage

```
- [ ] GET translations/processes/{process}/{lang} lists every screen the user expects (including web entry and interstitial)
- [ ] Nested screens appear once; nested screen content is translated on its own screen row
```

## Runtime preview (optional)

```
POST /api/1.0/screens/{screenId}/translate/{languageCode}
Content-Type: application/json

{
  "screenConfig": <optional override>,
  "inputData": { "field": "value" }
}
```

Response config should show translated labels for keys that have values in `translatables`.

## Common failures

| Symptom | Likely cause |
|---------|----------------|
| English still shown for logged-in user | User `language` not set or language not installed |
| English on anonymous web entry | Default Anon Language not set for process/language |
| Translation missing after edit | Label text changed in Screen Builder (new key) |
| 403 on API | Missing `view-translations` / `edit-translations` |
| Import error "Language not found" | Install package-translations on target instance ([finding](../../knowledge/findings/pm3-migration-import-translations-package.md)) |
| Translate with AI does nothing | package-ai not installed or `language-translation-strings` blocked |