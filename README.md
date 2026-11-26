# TechConnect Workshop 2026

This COMP315 mini project extends the original HTML and CSS with Laravel 12, Blade, MySQL and Eloquent. The class demo uses December 26–27, 2026 as the workshop dates. The original static files are kept in the project root. Laravel serves the Blade pages and the assets under `public/`.

## Run locally

You need PHP 8.2 or newer with `pdo_mysql` enabled, Composer and a running MySQL server. On a Windows machine using XAMPP, use the XAMPP shell or add `C:\xampp\php` to your PATH for the commands below.

1. Run `composer install` in the project root.
2. Copy `.env.example` to `.env`. In PowerShell, run `Copy-Item .env.example .env`.
3. Run `php artisan key:generate`.
4. For a new setup, create an empty MySQL database, for example `techconnect_workshop`. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env` to match your server. For an existing setup, keep your configured database name and skip step 5 if your tables are already in place. Laravel stores sessions and cache in local files.
5. Choose one way to set up the empty database.
   - For an empty application, run `php artisan migrate`. Laravel creates `users` and `registrations` and records the migrations in its own `migrations` table.
   - For a demo with two accounts and their registrations, import `database.sql` into the empty database using MySQL Workbench or phpMyAdmin. The export provides the application tables directly, so skip `php artisan migrate` on that database.
6. Run `php artisan serve` and open `http://127.0.0.1:8000`.

The SQL sample accounts are `attendee@example.test` and `guest@example.test`. Both use the password `password`. Use these credentials with the local demo database.

The Laravel web document root is `public/`.

## Walk through the code

| Team review stage | Where to look | What happens |
| --- | --- | --- |
| Original frontend in Blade | `resources/views/` and `public/style.css` | A shared Blade layout contains the header and footer. The home page keeps the existing sections. The create and edit screens share the original registration fields. |
| Routes and sessions | `routes/web.php` and `app/Http/Controllers/AuthController.php` | Named routes connect forms to controller actions. Sign-up validates the input and uses `Hash::make`. Login uses `Auth::attempt` and refreshes the session ID. Logout clears the session and refreshes the CSRF token. The built-in `auth` middleware protects registration routes. |
| Registration CRUD | `app/Http/Controllers/RegistrationController.php` | `store`, `index`, `update`, and `destroy` create, list, save changes to, and delete registrations. The controller queries through the signed-in user's relationship, so an ID owned by a different user returns 404. |
| MySQL tables and models | `database/migrations/` and `app/Models/` | `User::registrations()` defines a `hasMany` relationship. `Registration::user()` defines the inverse `belongsTo`. The indexed `user_id` foreign key links each registration to its account. Selected workshops are stored together as a JSON array. |

Laravel validates submissions on the server and sends field errors back to Blade. Eloquent binds values when it queries MySQL, and Blade escapes displayed user input. The `@csrf` directive supplies a token for every write form, and `@method` lets the edit and delete forms reach PUT and DELETE routes.

## Test with your team

1. As a guest, open `/registrations` and confirm Laravel sends you to login. Try signing up with mismatched passwords and then with valid details. Log out, try an incorrect password, and then log in with the correct one.
2. Submit the home registration form with a valid name, email and ticket. Select two workshops. Check that My Registrations lists the saved data. Edit the record, clear the workshops, save it and check the new values. Delete the record and check the list again.
3. Submit a bad registration through the browser's developer tools or disable client validation temporarily. Check that the server displays errors and leaves the existing data intact.
4. Create another record, copy its edit URL, then log in as a second account. Check that its list excludes the first account's record and the first account's edit URL returns 404.
