# projet_symfony — project README

Short summary
- Symfony 7.3 application (Kindness App). Implemented form-based authentication (registration + login), role-based admin access, and standard protections (CSRF, XSS escaping, SQL injection avoidance via Doctrine, password hashing).

What I changed / added
- User entity (`src/Entity/User.php`): implemented `UserInterface` and `PasswordAuthenticatedUserInterface`, added a `roles` JSON column, `plainPassword` property for registration, and core getters/setters. This lets Symfony use the entity as user provider.
- Security config (`config/packages/security.yaml`): switched provider to Doctrine entity (`App\\Entity\\User`), enabled `form_login` for `main` firewall, added logout, and added `access_control` so `/admin` requires `ROLE_ADMIN` and the rest of the app requires authentication.
- Registration form (`src/Form/RegistrationFormType.php`): uses `NotBlank` constraints and `Email` constraint for the email field. `plainPassword` is unmapped and validated (min length + NotBlank).
- Registration controller (`src/Controller/RegistrationController.php`): hashes the password with `UserPasswordHasherInterface`, sets default `ROLE_USER`, assigns a UUID to `User_id`, sets `CreationDate`, and persists via Doctrine (`$em->persist()` / `$em->flush()`).
- Security controller (`src/Controller/SecurityController.php`) and templates (`templates/security/login.html.twig`, `templates/registration/register.html.twig`): simple login & register pages. Login form includes CSRF token via `csrf_token('authenticate')`.
- Template updates: `templates/base.html.twig` now shows Login/Register or Logout and an Admin link when `ROLE_ADMIN` is granted.

Security protections implemented
- Password hashing: via `UserPasswordHasherInterface` before persisting.
- CSRF: Symfony forms include CSRF tokens by default; the manual login form uses `{{ csrf_token('authenticate') }}`.
- XSS: Templates use Twig auto-escaping (`{{ }}`) — do not use `|raw` on untrusted data.
- SQL injection: All DB writes use Doctrine ORM: `$entityManager->persist($entity); $entityManager->flush();` — do not build raw SQL with string concatenation.

How to run locally
1. Install dependencies (from project root):

```bash
composer install
```

2. If you change the entity (we updated `User`), generate & run migrations:

```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

3. Start the local server:

```bash
symfony server:start
```

4. Open http://localhost:8000/register to create a new user, then login at /login.

Notes and rationale
- I implemented forms & controllers manually (instead of running `make:registration-form` and `make:security:form-login`) to keep the change predictable and avoid generator collisions. If you prefer the maker-generated scaffolding, I can run those commands and adjust accordingly.
- Role names: default `ROLE_USER` and `ROLE_ADMIN` are used. If you want different names, tell me and I'll update `User` seeds and access_control rules.

If you want me to run the maker commands now and create migrations automatically, say "Run maker + migrations" and I'll run:

```bash
composer require --dev symfony/maker-bundle
symfony console make:registration-form
symfony console make:security:form-login
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

Feedback
- Tell me if you want the maker-generated scaffolding instead of the manual implementation, or if you prefer integer IDs instead of UUID strings for `User_id`.
