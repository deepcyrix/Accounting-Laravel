# AGENTS.md — Maxima Surface Conventions

> Source of truth for the repo's practical coding conventions. For the deeper architecture and validation flow, see `.agents/code-standard/DEV-NOTES.md`.

## Mission
- Maxima is a data-heavy Laravel application with workflow and approval patterns.
- Keep request handling explicit, business logic in services, and UI logic in Blade/helpers.
- Favor consistency with existing modules over clever abstractions.

## Stack
- PHP ^8.2, Laravel ^11.0
- Frontend: Blade, Bootstrap 4, jQuery, Vite, Sass
- Tests: Pest v2 on PHPUnit 10.5
- Formatter: Laravel Pint (`laravel` preset) — `pint.json`

## Required workflow
- Request -> Sanitize -> Validate -> Process -> Return
- Controller actions should stay thin; any non-trivial logic belongs in a Service or dedicated domain class.
- Use one FormRequest per action (`Store` / `Update`) and keep sanitization in `prepareForValidation()`.
- Compute derived values early, then validate them.
- Return a redirect + flash message or JSON response only after the service layer performs the work.

## Naming
- Classes: `PascalCase` (e.g. `ProjectController`, `ProjectStoreRequest`).
- Methods/variables: `camelCase`.
- DB columns / config keys: `snake_case`.
- Route names: `kebab-ish` dotted segments, e.g. `portal.projects.index`, `core.projects.batchDelete`.
- Files: match class name exactly; tests end in `Test.php`.
- Request classes: `{Model}{Action}Request`, e.g. `InvoiceStoreRequest`, `JournalEntryUpdateRequest`.

## Request & validation rules
- Use `prepareForValidation()` to normalize incoming data before validation.
- Normalize money, nested arrays, and "None"/empty select values before `rules()`.
- Keep validation rules explicit in `rules()` and add `messages()` for every important validation rule.
- Use `withValidator()` for cross-field rules and derived checks (totals, balances, relationship consistency).
- Prefer `validated()` and explicit field lists over `$request->all()`.
- Validate tenancy, existence, and domain constraints in the request layer when it makes sense.

## Architecture guardrails
- Controllers: route + auth + orchestration only.
- Services: business logic, DB transactions, item sync, calculations, side effects.
- Policies: authorization decisions; controllers should call `$this->authorize()` or policy methods rather than permission checks inline.
- Models: persistence and relationship definitions only; avoid putting heavy business logic there.
- Keep data flow obvious: request input is sanitized, validated, processed, then returned.

## Indentation & formatting
- 4 spaces, no tabs.
- PHP: Pint `laravel` preset. Run `./vendor/bin/pint` before committing.
- Blade: 4 spaces.
- JS/CSS: 4 spaces (existing Vite/Sass).

## Quotes
- PHP: single quotes for strings without interpolation; double quotes only when interpolating.
- Blade: double quotes for attributes.

## UI / color tokens
- Reuse existing Bootstrap 4 badge classes and project helpers (`projectBadge()`, `vatBadge()`).
- Do not introduce new color palettes or ad hoc helper classes without checking existing patterns.
- Reuse `bg-*` utilities and the documented badge tones already in the app.

## Git
- Branch names: lowercase kebab-case feature names (e.g. `bank-recon-filter`, `refactor-forms`).
- Commit messages: `<Type> => <description> (#issue)` where Type ∈ {Feature, Refactor, Update, Fix, Stop tracking, ...}.
- No force-push to `main`/`master`/`main-staging`.
- Run Pint + affected Pest tests before pushing.

## Testing
- Prefer targeted Pest tests for the changed area.
- Use `DatabaseTransactions` for feature tests; do not add `RefreshDatabase` unless the test truly requires a full reset.
- If you change behavior, cover the validation and business-path with a focused test.

## Do-not
- Do not use `RefreshDatabase` in Feature tests; use `DatabaseTransactions`.
- Do not use `$request->all()` in controllers; use `$request->validated()` / explicit fields.
- Do not call `hasPermissionTo()` in controllers; use `$this->authorize()` / Policy.
- Do not sanitize request payloads inside controllers or services after validation; normalize upstream in `prepareForValidation()`.
- Do not introduce new UI colors or styling systems that conflict with the repo's Bootstrap 4 conventions.
- Do not bypass the service layer for multi-step domain changes.

## Quick sanity checklist before finishing
- Does the request flow match Request -> Sanitize -> Validate -> Process -> Return?
- Are controllers thin and policies used for authorization?
- Did you run Pint and the relevant Pest tests?
- Did you match the repo's naming, route, and UI conventions?