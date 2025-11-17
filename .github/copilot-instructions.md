# Copilot / AI agent instructions — projet_symfony

Keep this short and concrete. Use the files and commands listed below when you need to change authentication, roles, templates or routes.

1) Big picture (what matters)
- Symfony 7.3 project (see `composer.json`). `symfony/security-bundle` is already required but the default `config/packages/security.yaml` uses an in-memory provider. To enable real users, switch to a Doctrine entity provider and adapt the `User` entity.
- Main entry points: controllers under `src/Controller/` (e.g. `AdminController` -> route `/admin`), entities under `src/Entity/`, templates under `templates/` (base: `templates/base.html.twig`).

2) Key files to edit
- Configure security: `config/packages/security.yaml` (firewalls, providers, access_control).
- User model: `src/Entity/User.php` — currently missing `roles` and does not implement `UserInterface`/`PasswordAuthenticatedUserInterface`. Add a `roles` field (json), implement required interfaces, and keep `Email` and `Password` columns.
- Registration/login forms: generators will create `src/Form/RegistrationFormType.php`, `templates/registration/`, and `templates/security/login.html.twig`.

3) Concrete commands (use these exact steps)
- Install maker (dev):
  - `composer require --dev symfony/maker-bundle`
- Create a User + registration & login scaffolding:
  - `symfony console make:user` (choose Doctrine entity, add `roles` field)
  - `symfony console make:registration-form`
  - `symfony console make:security:form-login`
  - `php bin/console make:migration`
  - `php bin/console doctrine:migrations:migrate`

4) Security-specific patterns to follow (project-specific)
- Use `config/packages/security.yaml` to set the provider to the entity and enable `form_login` on the `main` firewall. Example: provider -> `app_user_provider` with `entity: { class: App\\Entity\\User::class, property: Email }`.
- Require login for the app: add an `access_control` entry like `- { path: ^/, roles: IS_AUTHENTICATED_FULLY }` (place more specific rules first, e.g. `^/admin` -> `ROLE_ADMIN`). `AdminController` already uses `/admin` route.
- Hashing: password hashers are already configured (`password_hashers` → auto). Use the provided `UserPasswordHasherInterface` in the registration controller.

5) Form, validation, XSS, CSRF, SQL injection (how this repo handles them)
- Validation: use `new NotBlank(['message' => 'Ce champ ne peut pas être vide'])` in `RegistrationFormType.php` for mandatory fields (Email, Password, FirstName, LastName).
- CSRF: Symfony forms add CSRF tokens by default. If you create manual forms, include `<input type="hidden" name="_csrf_token" value="{{ csrf_token('authenticate') }}">` or use form CSRF protection.
- XSS: Twig escapes output by default (`{{ user_input }}` is escaped). Only use `|raw` when intentionally rendering trusted HTML.
- SQL injection: use Doctrine ORM—`$entityManager->persist($entity); $entityManager->flush();` (don't build manual SQL with string concatenation).

6) Admin UI and role checks
- Show admin UI only to admins in templates: `{% if is_granted('ROLE_ADMIN') %} <a href="{{ path('app_admin') }}">Admin</a> {% endif %}`. `AdminController` renders `templates/admin/index.html.twig`.

7) Quick code examples (where to apply changes)
- Update `src/Entity/User.php`: add `private array $roles = [];` with `#[ORM column(type: 'json')]` and implement `UserInterface` methods `getUserIdentifier()`, `getRoles()`, `eraseCredentials()`.
- Validator example for email in `src/Form/RegistrationFormType.php`:
  - `->add('email', EmailType::class, ['constraints' => [new NotBlank(['message'=>'Ce champ ne peut pas être vide']), new Email()]])`

8) Tests / dev workflow
- Use `symfony server:start` to run locally.
- Use `php bin/console doctrine:migrations:migrate` after changing entities.
- Maker bundle is dev-only; generator commands are expected.

9) Where to look for examples in this repo
- `config/packages/security.yaml` (current firewall/provider settings)
- `src/Entity/User.php` (current user model - needs update)
- `src/Controller/AdminController.php` and `templates/admin/index.html.twig` (admin area exists)
- `templates/base.html.twig` (global layout, add conditional nav for admin/user)

If anything above is unclear (preferred role names, required user fields, or desired admin UI behavior), tell me and I'll update this file with exact snippets and the minimal code edits to implement auth + registration + role-based admin UI.
