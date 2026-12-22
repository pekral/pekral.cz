# Admin (cool.pekral.test)

The admin manages the blog articles and the admin accounts. It runs on its own domain, `config('admin.domain')` (`ADMIN_DOMAIN`), and is built with Inertia v3 and Vue 3. The public website never loads admin code.

## Security model — keep every layer

- Authentication is Laravel Fortify with a password and mandatory TOTP two-factor. There is no registration and no password reset. Create the first account with `php artisan admin:create`.
- A signed-in user without confirmed two-factor reaches only `/two-factor/setup` (`two-factor.confirmed` middleware). Never add an admin route outside that group.
- Roles are `App\Enums\UserRole`: `admin` manages articles, accounts and settings; `editor` manages articles only. Account routes sit behind `can:manage-users`, settings routes behind `can:manage-settings`.
- A login is valid for the hours in the admin settings (`admin_settings.login_lifetime_hours`, default `config('admin.login_lifetime_hours')`). `RecordAdminLoginTime` stores the login time in the session and `EnsureAdminLoginIsFresh` (`admin.login.fresh`) signs the user out after that time. Tests get a fresh login time through `actingAs()` in `Tests\TestCase`.
- `AdminSecurityHeaders` sets a strict CSP with a per-request nonce, frame denial, `no-store` and `noindex`. Do not add inline scripts or inline `<style>`; put admin CSS in `resources/css/admin.css`.
- Every admin route is inside `Route::domain(config('admin.domain'))` in `routes/admin.php`. The catch-all at the end returns 404 for anything else on that host.
- Rate limits: `login`, `two-factor` and `mcp` limiters in `FortifyServiceProvider`, plus `throttle` on sensitive POST routes.

## Backend conventions

- Controllers in `app/Http/Controllers/Admin/` stay thin: a FormRequest in `app/Http/Requests/Admin/`, an Action in `app/Actions/Admin/`, an `Inertia::render()` with DTO props from `app/Data/Admin/`.
- Reads go through Repositories, writes through ModelManagers. Article rules live in `App\Concerns\ArticleValidationRules`, account rules in `App\Concerns\UserAccountValidationRules`; the HTTP forms and the MCP tools share them.

## Frontend conventions

- Pages live in `resources/js/admin/Pages/`, shared parts in `Components/` and `Layouts/`. Pages under `Auth/` render without the admin layout.
- The UI is Czech, minimal and dark only. `SetAdminLocale` (first in the `admin` middleware group) sets the `cs` locale, so validation, login and two-factor errors come from `lang/cs/validation.php`, `lang/cs/auth.php` and `lang/cs.json`; add a Czech attribute name to `validation.attributes` for every new form field. The MCP endpoint stays English for agents. The layout, sidebar, form fields and toasts follow the Aicountis admin; the colours are the site colour tokens and the font is the self-hosted Inter in `resources/fonts/inter`.
- Use the component classes from `admin.css` (`panel`, `field`, `field-wide`, `label`, `btn-primary`, `btn-ghost`, `btn-danger`); do not introduce a component library.
- Success messages are toasts: redirect with `->with('status', '<key>')` and add the key to `Components/Toaster.vue`. Validation and network errors show a generic error toast automatically; field errors use `InputError`.
- Use `useForm` for forms. File uploads use `forceFormData`; an update with a file posts with `_method: 'put'`.
- Article Markdown is edited in `Components/MarkdownEditor.vue` (CodeMirror 6, MIT). It reads the CSP nonce from the `csp-nonce` meta tag; never drop `EditorView.cspNonce`. Its preview posts to `/articles/preview`, which renders through `ArticleDataBuilder::renderMarkdown()`, the same converter as the website.

## AI agents (MCP)

- `App\Mcp\Servers\AdminServer` is served at `https://<admin domain>/mcp` behind `auth:sanctum` and `throttle:mcp`. Users create tokens on the "AI agenti" page; a token gets the abilities of the user's role (`App\Enums\McpAbility`) and expires after `config('admin.mcp_token_lifetime_days')`.
- Every tool extends `ArticleTool` or `UserTool` (both `RoleScopedTool`). A tool is listed only when both the role and the token allow its ability, and it checks again when called. A new tool must follow the same pattern and must call the same Actions as the HTTP controllers.

## Testing

- Admin tests live in `tests/Feature/Admin/` and call admin URLs through `adminUrl('/path')`.
- Use `UserModel::factory()->withConfirmedTwoFactor()` for a signed-in user, `->admin()` for the admin role, and `AdminServer::actingAs($user)` together with `Sanctum::actingAs($user, $abilities)` for MCP tools.
