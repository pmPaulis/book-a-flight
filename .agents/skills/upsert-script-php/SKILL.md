---
name: upsert-script-php
description: Create, update, or fetch a ProcessMaker script by title using a PHP file under projects/{slug}/scripts/. Uses the PM Studio MCP plugin, through the `upsert-script` MCP tool when connected and otherwise its deploy API through the CLI. Filename without .php is the script title.
---

# Upsert or fetch script PHP

Git PHP is the source of truth unless the user asked to **pull** from the instance. Lookup is by **title** (basename), never by id.

CLI auth uses the workspace `.env` (`PM_BASE_URL` and `PM_SYNC_TOKEN`). With an authenticated PM Studio MCP session, run `pm-auth.php prepare <host>`, call `create-cli-auth-code` with its public challenge, then run `pm-auth.php redeem <code>`; repeat the exchange after expiration. The verifier and token stay local. For browser-based OAuth login and automatic refresh, use `.processmaker/cli/pm-auth.php` from the workspace CLI installed by `get-skills-archive`; a manually supplied API token remains supported.

## Push

`POST /api/1.0/deploy-script` — on **update**, required `version_name` → Version History `subject` (package-versions). The server prefixes the subject with `[Studio MCP] New:` or `Update:` (a create is recorded even without `version_name`).

Body: `name` (title), `code` (full PHP), optional `description`, `script_category_name`, `script_executor_id` or `script_executor_title` (a `php` executor; the id wins), `allow_in_process`, and `execution_mode` (`bare`|`modules`).

### Plugin scripts (without Docker)

A wrapper that `use`s `ProcessMaker\Package\...` must run with **Allow Run Script without Docker** (`allow_in_process=true`). Deploy auto-sets that (and `execution_mode=modules`) when the code has such a `use`; pass `allow_in_process: false` only to force Docker. Requires `CORE_SERVICE_TASK_ENABLED` on the instance. Keep the wrapper thin:

```php
<?php

declare(strict_types=1);

use ProcessMaker\Package\{PackagePascal}\Projects\{ProjectPascal}\Application\{UseCaseClass};

$useCase = $useCase ?? new {UseCaseClass}();

return $useCase->execute(is_array($data ?? null) ? $data : []);
```

### Executor

Without an executor, a new script goes to the first `php` executor on the instance. Optional `--executor 13` (id) or `--executor "my-executor"` (title), or `PM_SCRIPT_EXECUTOR` in `.env`, selects a `php` executor (also on update). A missing executor or one that is not `php` returns 422.

Sidecars (same basename as the script): `{name}.description.txt`, `{name}.category.txt` (default category **Uncategorized** when the category file is absent).

**Provided by PM Studio MCP.** The deploy API and the matching MCP tools come from the PM Studio MCP plugin, which must be installed and enabled on the instance (a 404 from the CLI usually means it is not). With `processmaker-mcp-studio` connected, prefer the `upsert-script` and `get-script-php` tools: pass the file's full content, no token needed. When `PM_DESIGNER_PROJECT_ID` is set, pass `project_id` on **create** via MCP (or `project_id` in the deploy POST body); after **CLI-only** create, use [pm4-project](../pm4-project/SKILL.md) Assign. The CLI below needs `PM_SYNC_TOKEN` and is the fallback for scripts and CI. Creating needs the `create-scripts` permission and updating needs `edit-scripts`.

```bash
XDEBUG_MODE=off php .agents/skills/upsert-script-php/scripts/upsert-script.php projects/{slug}/scripts/{slug}-action.php
```

## Pull

`GET /api/1.0/script-php?name={title}`

```bash
XDEBUG_MODE=off php .agents/skills/upsert-script-php/scripts/get-script.php projects/{slug}/scripts/{slug}-action.php
```

```bash
XDEBUG_MODE=off php .agents/skills/upsert-script-php/scripts/get-script.php --name {slug}-action
```

Do not reimplement HTTP. Do not `git commit` unless asked.

## Rollback

With `processmaker-mcp-studio` connected, undo a change with `list-asset-versions` (type `script`, name) and then `rollback-asset` with the `version_id` and a `reason`; it publishes the old content as a new version labeled `[Studio MCP] Rollback to #id:`. Without those tools, push the earlier file again with `change_kind: "rollback"` in the `upsert-script` tool or deploy body; the CLI has no flag for it.

## Local HTTPS and updates

- A local instance with a self-signed certificate fails with `SSL certificate problem`. Pass `--insecure` (or set `PM_INSECURE=1`) for local development only, or set `PM_CA_BUNDLE=/path/to/ca.pem` (or `CURL_CA_BUNDLE`) to keep verification on. Using `http://` for a local host also works.
- Updating an asset that already exists needs `--version-name "short change summary"`. Without it the API returns 422 and the CLI prints a hint.

## Compose

| Next step | Skill |
| --- | --- |
| Screens | [upsert-screen-yaml](../upsert-screen-yaml/SKILL.md) |
| Process BPMN | [upsert-process-bpmn](../upsert-process-bpmn/SKILL.md) |

## Workflow

```
Push:
- [ ] 1. File under projects/{slug}/scripts/*.php
- [ ] 2. basename == ProcessMaker script title
- [ ] 3. Run upsert-script.php
- [ ] 4. Confirm action created or updated and script_id
```
