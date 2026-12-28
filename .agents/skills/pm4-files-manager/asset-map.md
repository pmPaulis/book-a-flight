# Files Manager Asset Map

## Core Files API (`routes/api.php`, prefix `/api/1.0`, middleware `auth:api`)

| Method | Path | Controller | Middleware / Policy | Purpose |
|--------|------|------------|---------------------|---------|
| `GET` | `/files` | `FileController@index` | `can:view-files` | Paginated `Media` list (`filter`, `order_by`, `order_direction`, `per_page`) |
| `GET` | `/files/{file}` | `FileController@show` | `can:view,file` | Single `Media` metadata |
| `GET` | `/files/{file}/logs` | `FileController@showLogs` | `auth:api` | Access/audit logs (`MediaLog`) |
| `GET` | `/files/{file}/contents` | `FileController@download` | `can:view,file` | Download file binary |
| `POST` | `/files` | `FileController@store` | `can:create,Media` | Upload media attached to `model` + `model_id` |
| `PUT` | `/files/{file}` | `FileController@update` | `can:update,file` | Update file metadata |
| `DELETE` | `/files/{file}` | `FileController@destroy` | `can:delete,file` | Delete file |
| `GET` | `/requests/{request}/files` | `ProcessRequestFileController@index` | `can:view,request` | List files for a request (optional `name` or `id` filter) |
| `GET` | `/requests/{request}/files/{file}` | `ProcessRequestFileController@show` | `can:view,request` | Single request file |
| `POST` | `/requests/{request}/files` | `ProcessRequestFileController@store` | `can:participate,request` | Upload file to request (supports chunked upload) |
| `DELETE` | `/requests/{request}/files/{file}` | `ProcessRequestFileController@destroy` | `can:participate,request` | Delete request file |

## `package-files` API (`package-files/routes/api.php`, prefix `/api/1.0`, middleware `auth:api`)

| Method | Path | Controller | Purpose |
|--------|------|------------|---------|
| `GET` | `/requests/{request}/folders` | `ProcessRequestFileController@index` | Folder tree + files (`FileFolderCollection`, optional `parent`) |
| `GET` | `/file-manager/{media}` | `FileManagerController@show` | Media metadata enriched with `createdBy` / `updatedBy` users |
| `POST` | `/file-manager` | `ProcessRequestFileController@storePublicFile` | Upload a file to the system `Public Files` request |
| `PUT` | `/file-manager/{media}` | `FileManagerController@edit` | Rename file (`name`) / update `custom_properties.updatedBy` |
| `POST` | `/file-manager-accessed` | `FileManagerController@access` | Dispatch `FilesAccessed` audit event (`file`, `route`) |
| `POST` | `/folders` | `FolderManagerController@store` | Create folder (`name`, optional `parent`) |
| `PUT` | `/folders/{folder}` | `FolderManagerController@edit` | Rename/update folder (`name`, optional `parent`) |
| `GET` | `/shareables` | `ShareableController@index` | List shares created by current user (filterable by `shareable_type`, `shareable_id`, `receivable_type`, `receivable_id`) |
| `GET` | `/shareables/files-shared-with-me` | `ShareableController@filesSharedWithMe` | Files shared with current user (`FileFolderCollection`) |
| `POST` | `/shareables` | `ShareableController@store` | Sync shared users for `file_id` (`user_ids` array) |
| `GET` | `/starred-files` | `StarFileController@myStarredFiles` | Starred files/folders (`FileFolderCollection`) |
| `GET` | `/starred-files-flat` | `StarFileController@myStarredFilesFlat` | Flat array of starred `media_id`s and folder paths |
| `POST` | `/starred` | `StarFileController@store` | Star a file (`id`) or folder (`object: "folder"`, `modelId`, `modelType`, `path`) |
| `DELETE` | `/starred` | `StarFileController@destroy` | Unstar by `id` (numeric `media_id` or folder path string) |

## Web Routes (`package-files/routes/web.php`)

| Method | Path | Auth | Purpose |
|--------|------|------|---------|
| `GET` | `/file-manager/{path?}` | `web`, `auth` | Files Manager UI |
| `GET` | `/file-manager/download/{media}` | `web`, `auth` | Download single media |
| `GET` | `/file-manager/download-folder` | `web`, `auth` | Download folder as ZIP |
| `GET` | `/requests/{request}/files/{filePath?}` | `web`, `auth` | Request files view / viewer |
| `GET` | `/public-files/{fileName?}` | None (`sanitize`, `bindings`) | Public download of files in the `Public Files` request |
