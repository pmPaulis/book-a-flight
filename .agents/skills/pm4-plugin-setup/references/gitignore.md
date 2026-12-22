# Local files that a ProcessMaker workspace never commits

The plugin setup commits with `git add -A`, so every file in the folder ends up in the repository unless `.gitignore` excludes it. package-skeleton ships these lines; add any missing ones to an older plugin or a workspace without a plugin.

## Keep committed

The skills and the agents read these files in every clone. Never ignore `.agents/` or `.processmaker/` as whole folders.

| Path | Why |
| --- | --- |
| `.agents/skills/`, `pm-skills-lock.json` | The team shares the same skill versions |
| `.agents/pm-project.json` | Project type and Designer Project id for later sessions |
| `.processmaker/cli/` | The skill scripts load `pm-oauth.php` from it |
| `.mcp.json`, `.cursor/mcp.json`, `.vscode/mcp.json`, `opencode.json` | Shared MCP server URLs; MCP uses OAuth, so they hold no secret |
| `.env.example` | Template without values |

## Never commit

Append the lines that are missing, under this comment, without rewriting the rest of the file:

```gitignore
# Local secrets (credentials written by .processmaker/cli/pm-auth.php)
.env
.env.*
!.env.example
.pm-auth-*
.pm-oauth-*

# Skills installer temporary state (.agents/skills and pm-skills-lock.json ARE committed)
.agents/.pm-skills-install.lock
.agents/.pm-skills-stage-*/
.pm-skills-lock-*
pm-skills-archive*.json
pm-skills-bootstrap*.php

# Personal AI-agent and editor state (shared MCP configs stay committed)
.claude/settings.local.json
.claude/worktrees/
.codegraph/
.opencode-home/
.DS_Store
```

## Fix a repository that already committed them

Run from the repository folder after updating `.gitignore`:

```bash
git ls-files -ci --exclude-standard   # tracked files that are now ignored
```

When it lists files, untrack them and commit:

```bash
git ls-files -ci --exclude-standard -z | xargs -0 git rm --cached --quiet --
git add .gitignore && git commit -m "chore: ignore local agent files"
```

`git rm --cached` only stops tracking: the local files, `.env` included, stay on disk. Never delete them, and never rewrite history to remove them. If `.env` or a `.pm-auth-*` / `.pm-oauth-*` file was ever pushed, tell the user that the credential in it is exposed: they should sign in again with `pm-auth.php` (a new token replaces it) and revoke the old token in ProcessMaker.

## Check before a commit

```bash
git status --porcelain
```

Stop and fix `.gitignore` if the output lists `.env` or any `.env.*` other than `.env.example`, `.pm-auth-*`, `.pm-oauth-*`, `.pm-skills-*`, `pm-skills-archive*` or `pm-skills-bootstrap*`.
