# AGENTS.md

## File Convention: AI-CONTEXT-NOTE

Every code file created or edited in this project MUST carry a token-efficient `AI-CONTEXT-NOTE` JSON header so agents know each file's role and what depends on it.

### Format Rules

- The `AI-CONTEXT-NOTE` must be the FIRST line of the file (or immediately after a shebang line). For PHP files, place it as the first statement after `<?php`.
- The JSON MUST be written entirely on ONE line — never multi-line.
- No spaces — no space after `:`, `,`, `{`, or `}`. Only spaces inside string values are allowed.
- No filler text. Only the comment marker and the one-line JSON.

### Comment Format by Language

- PHP: `// AI-CONTEXT-NOTE:{"R":"..."}`
- Python: `# AI-CONTEXT-NOTE:{"R":"..."}`
- JS/TS: `// AI-CONTEXT-NOTE:{"R":"..."}`
- HTML/Blade: `<!-- AI-CONTEXT-NOTE:{"R":"..."} -->`
- JSON: cannot host the note as a comment — use a sibling key or skip for pure config.

### JSON Schema

```json
{"R":"One sentence describing what this file does.","IDD":[{"?":"Key architectural decision"}],"A":[{"!!!":"Most critical file that depends on this","CRITICAL":"What breaks if this file changes"}],"AB":[{"?":"Config/ENV file","What changes to it impact this file"}],"E":[{"!!!":"Most critical test that MUST run first"},{"*":"What edge cases to double-check"}]}
```

### Key Map

- `R` — ROLE: one sentence describing what this file does.
- `IDD` — IMPORTANT DEVELOPER DECISIONS: key architectural decisions, why chosen, trade-offs.
- `A` — AFFECTS: files that depend on this file.
- `AB` — AFFECTED BY: config/ENV files and dependencies that impact this file.
- `E` — ON FILE EDIT: tests/checks/behaviors/edge cases to verify when editing.

### Severity Legend

- `!!!` — CRITICAL, highest severity. Cannot be skipped.
- `!!` — High severity. Should never be skipped.
- `!` — Important.
- `?` — Informational.
- `*` — Extra quality check.

### Editing Rules

1. Update `R` if the file's purpose changed.
2. Update `A` / `AB` if dependencies changed.
3. Update `E` with the actual tests/checks relevant now.
4. Update `IDD` only if a decision actually changed.
5. **Never delete an existing `AI-CONTEXT-NOTE`.**