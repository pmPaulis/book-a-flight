# Files Manager Verification

1. **Upload / metadata**: `GET /api/1.0/file-manager/{media_id}` returns the expected `file_name`, `mime_type`, `custom_properties`, and `createdBy`/`updatedBy`.
2. **Download**: `GET /api/1.0/files/{media_id}/contents` returns `200` with the expected content type; for public files, `GET /public-files/{fileName}` serves the file without authentication.
3. **Folders**: `GET /api/1.0/requests/{request_id}/folders` lists the created/renamed folder under the expected `parent` (remember empty folders only appear on the `Public Files` request).
4. **Sharing**: `GET /api/1.0/shareables?shareable_id={media_id}` lists the exact expected `receivable_id`s, and a recipient sees the file in `GET /api/1.0/shareables/files-shared-with-me`.
5. **Starring**: `GET /api/1.0/starred-files-flat` includes (after `POST /starred`) or excludes (after `DELETE /starred`) the target `media_id` or folder path.
6. **Audit logs**: `GET /api/1.0/files/{media_id}/logs` records access/download/update events when auditing is enabled.
