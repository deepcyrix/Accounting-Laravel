# AGENTS.md — Maxima Surface Conventions

> Source of truth for surface-level conventions. Deep architecture: `.agents/DEVELOPER_NOTES.md`. Machine mirror: `.agents/standard.json`.

## Stack
- PHP ^8.2, Laravel ^11.0
- Frontend: Blade, Bootstrap 4, jQuery, Vite, Sass
- Tests: Pest v2 on PHPUnit 10.5
- Formatter: Laravel Pint (`laravel` preset) — `pint.json`

## Naming
- Classes: `PascalCase` (e.g. `ProjectController`, `ProjectStoreRequest`).
- Methods/variables: `camelCase`.
- DB columns / config keys: `snake_case`.
- Route names: `kebab-ish` dotted segments, e.g. `portal.projects.index`, `core.projects.batchDelete`.
- Files: match class name exactly; tests end in `Test.php`.

## Indentation & Formatting
- 4 spaces, no tabs.
- PHP: Pint `laravel` preset. Run `./vendor/bin/pint` before committing.
- Blade: 4 spaces.
- JS/CSS: 4 spaces (existing Vite/Sass).

## Quotes
- PHP: single quotes for strings without interpolation; double quotes only when interpolating.
- Blade: double quotes for attributes.

## Colors / UI tokens
- Use existing Bootstrap 4 badge classes and project helpers (`projectBadge()`, `vatBadge()`).
- Do not introduce new color palettes; reuse `bg-*` utilities and the documented badge colors.

## Git
- Branch names: lowercase kebab-case feature names (e.g. `bank-recon-filter`, `refactor-forms`).
- Commit messages: `<Type> => <description> (#issue)` where Type ∈ {Feature, Refactor, Update, Fix, Stop tracking, ...}.
- No force-push to `main`/`master`/`main-staging`.
- Run Pint + affected Pest tests before pushing.

## Do-not
- Do not use `RefreshDatabase` in Feature tests (use `DatabaseTransactions`).
- Do not use `$request->all()` in controllers; use `$request->validated()` / explicit fields.
- Do not call `hasPermissionTo()` in controllers; use `$this->authorize()` / Policy.