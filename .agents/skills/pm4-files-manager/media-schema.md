# Media and folder fields

## `Media` (core)

Request and Public Files uploads are `ProcessMaker\Models\Media` rows (Spatie Media Library). File Manager folder placement uses **`custom_properties`** on the media record:

| Property | Meaning |
|----------|---------|
| `data_name` | Screen/control field name or path; slash-separated values can auto-create nested `folders` on `GET .../folders` when `parent` is null |
| `parent` | `folders.id` for File Manager hierarchy, or `null` for root |
| `createdBy` | User id (set on upload) |
| `updatedBy` | User id (set on rename/edit via `PUT /file-manager/{media}`) |

Core upload to a request uses `POST /api/1.0/requests/{request}/files` (chunked upload supported). Generic attach uses `POST /api/1.0/files` with `model`, `model_id`, and `data_name` query parameters.

## `Folder` (`package-files`)

| Field | Notes |
|-------|--------|
| `name` | Required; unique per `parent` (same name allowed under different parents) |
| `parent` | Parent folder id or `null` |
| `user_id` | Owner; API sets from authenticated user on create/edit |

## `Shareable`

Shares a `Media` record (`shareable_type` = `ProcessMaker\Models\Media`) with users (`receivable_type` = `ProcessMaker\Models\User`). `POST /shareables` body: `file_id`, `user_ids` (full recipient list per sharer).

## `StarredFile`

Stars either a `media_id` or a folder path string (`folder`, e.g. `/requests/{id}/files/{path}`).