---
name: pm4-files-manager
description: >-
  package-files and core Media API: request files, folders, public files,
  shareables, starred. Not screen FileUpload, IDP, or PDF tasks.
---

# PM4 Files Manager

**Files Manager** (`processmaker/package-files`) extends core `Media` / `FileController` / `ProcessRequestFileController` with folder hierarchies (`folders`), **Public Files** (backed by the system `Public Files` process request, `package_key = package-files/public-files`), **Shared with Me** (`shareables`), **Starred** files/folders (`starred_files`), and web downloads (`/file-manager/...`, `/public-files/{fileName}`).

Requires `package-files` installed and enabled for folders, public files, sharing, starring, and the `/file-manager` UI. Core `/api/1.0/files` and `/api/1.0/requests/{request}/files` exist in ProcessMaker core.

References: [asset-map.md](asset-map.md) (API and UI), [media-schema.md](media-schema.md) (`Media` / `Folder` / share fields), [lookup.md](lookup.md) (media, folder, request, and user ids), [verify.md](verify.md) (checks). Examples: [examples/](examples/).

User docs: [File Management](https://docs.processmaker.com/docs/file-management) (admin/workspace: Public, Shared, Starred), [File Manager](https://docs.processmaker.com/docs/file-manager) (case files). Where they disagree with these files on API paths and `custom_properties` semantics, trust these files (checked against `package-files` and core `ProcessMaker/Http/Controllers/Api/FileController`).

## Not this skill

| User wants | Use instead |
|------------|-------------|
| Add a FileUpload / FileDownload control to a screen | [pm4-screen](../pm4-screen/SKILL.md) |
| Generate a PDF from a screen in BPMN | [pm4-pdf-generator](../pm4-pdf-generator/SKILL.md) |
| Send an uploaded file to IDP | [pm4-idp](../pm4-idp/SKILL.md) |
| Attach a request file to a Send Email task | [pm4-send-email](../pm4-send-email/SKILL.md) |
| Map PM3 Input Documents to PM4 FileUpload | [pm3-pm4-input-documents](../pm3-pm4-input-documents/SKILL.md) |
| Generic 422 / PMQL / pagination | [pm-api-contracts](../pm-api-contracts/SKILL.md) |

## Before changing anything

Ask only if missing:

1. **Scope** — core request files (`/requests/{request}/files`), File Manager folders/public files (`/file-manager`, `/folders`), sharing (`shareables`), or starring (`starred`).
2. **Target ids** — `request_id`, `media` (`file`) id, `folder` id, or recipient `user_ids`.
3. **Visibility** — request-scoped (governed by `MediaPolicy` and request participation) vs **Public Files** (`/public-files/{fileName}`, served without auth middleware).
4. **Permissions** — `view-files`, `create-files`, `update-files`, `delete-files`, or request-level `view` / `participate` / `update` (`MediaPolicy`).

Look up request, media, folder, and user ids ([lookup.md](lookup.md)). **Never invent `media` or `folder` ids.**

## Required

1. **`package-files` enabled** — required for `/file-manager`, `/folders`, `/shareables`, `/starred`, `/requests/{request}/folders`, and `/public-files/{fileName}`.
2. **Public Files backing request** — on package install, `FilesPermissionSeeder` runs `AddPublicFilesProcess::call()`, which creates or updates the system `Public Files` process (`package_key = package-files/public-files`) and ensures a backing request exists; `POST /api/1.0/file-manager` uploads attach to that request (not a user-selected case).
3. **Folder uniqueness** — `Folder::rules()` enforces unique `(name, parent)` in `folders`; `user_id` is set from `Auth::user()->id`.
4. **Shareables replace-list semantics** — `POST /api/1.0/shareables` (`file_id`, `user_ids`) syncs recipients for the current user: removes existing shares not in `user_ids`, adds new ones, and sends `FileShareNotification` only to newly added users.
5. **Authorization** — core `/files` routes use `MediaPolicy` (`view-files`, `create-files`, `update-files`, `delete-files`, or model policy); `GET /api/1.0/file-manager/{media}` checks `AuthHelper::checkAuth($user, $media)`.

## Workflow

```
- [ ] 1. Confirm package-files is installed when using folders, public files, shareables, or starred files
- [ ] 2. Resolve request_id, media id, folder id, and user_ids (lookup.md)
- [ ] 3. For core files: use /api/1.0/files or /api/1.0/requests/{request}/files
- [ ] 4. For folders: POST /api/1.0/folders (name, optional parent) or PUT /api/1.0/folders/{folder}
- [ ] 5. For public files: POST /api/1.0/file-manager (chunked/multipart upload) → download via /public-files/{fileName}
- [ ] 6. For sharing/starring: POST /api/1.0/shareables (full user_ids list) or POST/DELETE /api/1.0/starred
- [ ] 7. Verify listing, metadata, and download access (verify.md)
```

## Gotchas

- **`PUT /api/1.0/file-manager/{media}` `parent` bug**: in `FileManagerController::edit()`, passing `parent` casts `$request->input('name')` instead of `parent` to `(int)` when setting `custom_properties.parent`. Avoid relying on `PUT /file-manager/{media}` to move a file between folders without verifying `custom_properties.parent` afterward.
- **Slash-separated `data_name` auto-creates folders**: `GET /api/1.0/requests/{request}/folders` inspects `custom_properties.data_name`; if it contains `/` and `custom_properties.parent` is `null`, it creates nested `Folder` rows and updates `custom_properties.parent` on the `Media` record.
- **`POST /api/1.0/shareables` is a sync, not an append**: omitting an existing `user_id` from `user_ids` deletes that user's `Shareable` record for the current sharer.
- **Empty folders only show on Public Files**: `GET /api/1.0/requests/{request}/folders` sets `$showEmptyFolders = false` for normal requests and `true` only for the `Public Files` backing request.

## Done when (static)

```
- [ ] package-files is enabled when using folders, public files, shareables, or starred endpoints
- [ ] Media id / folder id / request id were resolved via API, not invented
- [ ] Shareables: GET /shareables?shareable_id={media_id} matches the intended user_ids after POST
- [ ] Folder create/rename respects unique (name, parent) for folders table
- [ ] Download paths work: /files/{id}/contents (auth) or /public-files/{fileName} for public uploads
- [ ] custom_properties.parent reflects the intended folder when folder placement matters
```
