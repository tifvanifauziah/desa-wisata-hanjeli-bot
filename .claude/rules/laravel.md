# Laravel Development Rules

## 1. Project Context
- Project targets PHP `^8.3` and Laravel `^13.0` per `composer.json`; `composer.lock` records Laravel `13.43.0`.
- The PHP CLI detected in the repository audit was `8.1.6`, below the requirement. Use PHP 8.3 or newer for Composer and Artisan commands.
- Follow the installed dependency versions and the Laravel conventions already used in this repository. Do not upgrade or downgrade dependencies without approval.

## 2. DPPL Layer Mapping
The project is one Laravel application organized around its features. The four DPPL layers below are a conceptual mapping, not formally separated packages or namespaces:
- **Presentation:** Filament Resources/Pages/Widgets, Blade views, and routes.
- **Application:** HTTP controllers, services, observers, and some process orchestration in Filament Pages/Actions.
- **Domain:** business entities represented by Eloquent models in `app/Models`.
- **Data Access:** Eloquent queries/relationships and Laravel migrations/configuration.

Responsibilities overlap in the current code. In particular, Eloquent models represent domain data and also perform persistence. Do not claim that a separate Domain layer or Data Access repository layer already exists.

## 3. Models
- Use Eloquent models for the tables and relationships that exist in migrations.
- Keep table names, primary keys, casts, fillable attributes, and relationship keys consistent with the actual schema and neighboring models.
- Check the model and its migration before changing a relationship or persistence behavior.
- Models may contain relationships, accessors, and lifecycle behavior as used by existing code. Avoid duplicating substantial workflows in models when an existing service or application flow is appropriate.

## 4. Controllers and Routes
- Keep controllers at the HTTP boundary: read/validate request input where appropriate, coordinate the requested operation, and return a response.
- Existing controllers include PDF export controllers and `TelegramBotController`; do not move unrelated UI or domain behavior into them.
- Reuse existing routes where suitable, ensure route targets and middleware are correct, and avoid duplicate routes.
- Filament form input is commonly handled by Filament Resources/Pages; use the validation boundary already present in the flow rather than adding a parallel endpoint without need.

## 5. Services and Observers
- Use an existing service for cohesive application workflows or calculations, following examples in `app/Services` such as `PengukuranSdgService` and prediction services.
- Services currently query Eloquent models directly. Do not introduce Repository/DAO interfaces or implementations by default; add an abstraction only when a demonstrated requirement and project approval justify it.
- Observers handle model lifecycle reactions already used by the project, such as refreshing related SDGs measurements after booking/payment changes. Keep observer work consistent with registered observers and avoid duplicating the same reaction in multiple places.
- Do not invent business rules or change transaction, pricing, payment-status, revenue-sharing, or prediction behavior without checking PRD and current implementation and obtaining clarification when the requirement is not specified.

## 6. Database and Transactions
- Use Laravel migrations for approved schema changes; preserve existing table/column names and foreign-key integrity.
- Use database transactions for related writes that must succeed or roll back together, following existing flow boundaries.
- Do not drop tables/columns, reset the database, or delete data without explicit approval. Never run `migrate:fresh` or `db:wipe` without explicit approval.

## 7. Errors and Validation
- Inspect the relevant error message and logs before changing code.
- Validate input at the existing request or Filament form boundary and provide clear feedback.
- Do not hide failures with broad catches, silent fallbacks, or success-shaped responses; follow the existing error-reporting pattern.

## 8. Testing
- Run the most relevant existing tests after a behavior change; use `php artisan test` or `composer run test`.
- Tests are organized by Unit and Feature suites in `phpunit.xml`. Existing tests are minimal examples, so do not treat them as coverage of business workflows.
- Report accurately which checks were run and whether they passed.