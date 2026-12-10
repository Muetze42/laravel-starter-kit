## Git Workflow

- Leave your changes unstaged. Only the user may create or amend commits.

## Language Convention
- Route names, URI segments, and all routing identifiers MUST be in English unless explicitly instructed otherwise.
- Examples: `user.profile.edit`, `/orders/create` (CORRECT)
- Examples: `benutzer.profil.bearbeiten`, `/bestellungen/erstellen` (WRONG)
- Review this convention when starting a new application — some projects may require localized routes.

## Error Handling

- Do NOT wrap code in try-catch blocks unless there is a specific, justified reason to handle the exception.
- Let exceptions bubble up naturally — Laravel's exception handler takes care of reporting and rendering.
- Do NOT clutter the log with unnecessary `Log::` statements, `logger()` calls, or debug output. Only log when explicitly instructed.

## Code Formatting

- Follow all formatting rules defined in `.editorconfig`
- Use the configured tab size for indentation
- Never assume or override indentation settings

### Empty Constructors

- Empty constructors MUST use a multiline body containing `//`, matching the existing application and Laravel framework style. Never write an empty constructor body as `{}`.
- When constructor parameters span multiple lines, put each parameter on its own line and use a trailing comma.

```php
public function __construct(
    protected ProcessRunner $runner,
    protected Filesystem $files,
) {
    //
}
```

## Frontend Tests

- Do not test exact font sizes, spacing values, margins, padding, or other visual distance measurements in frontend tests.
- Prefer testing behavior, accessibility, visible states, and meaningful layout outcomes instead of brittle styling details.

## Project Documentation

### Location
- All project documentation belongs in `/docs` as Markdown files

### What to Document
- Significant changes and feature implementations
- Architectural decisions and rationale
- API integrations and third-party service configurations
- Complex business logic or workflows
- Development guidelines and conventions
- Troubleshooting guides and common issues
- Any information that would help developers or Claude Code understand the project

### Documentation Standards
- Write clear, concise Markdown
- Keep documentation up-to-date when making related code changes
- Documentation should be useful for both human developers and AI assistants
