# Files Manager Lookups

Resolve real IDs before calling write endpoints. Never guess `media`, `folder`, `request`, or `user` IDs.

## List core files

```http
GET /api/1.0/files?filter=invoice&order_by=updated_at&order_direction=desc&per_page=20
```

## List files and folders for a request

```http
GET /api/1.0/requests/{request_id}/files
GET /api/1.0/requests/{request_id}/folders
GET /api/1.0/requests/{request_id}/folders?parent={folder_id}
```

## Inspect a single file with creator/updater info

```http
GET /api/1.0/file-manager/{media_id}
```

## List existing shares for a file (before syncing `POST /shareables`)

```http
GET /api/1.0/shareables?shareable_id={media_id}
```

## List files shared with current user

```http
GET /api/1.0/shareables/files-shared-with-me
```

## List starred files

```http
GET /api/1.0/starred-files
GET /api/1.0/starred-files-flat
```

## Find target users for sharing

```http
GET /api/1.0/users?filter={name_or_email}
```
