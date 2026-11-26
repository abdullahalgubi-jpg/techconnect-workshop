# TechConnect Workshop 2026

This COMP315 mini project extends the original HTML and CSS with Laravel 12, Blade, PostgreSQL, and Eloquent. The class demo uses December 26–27, 2026 as the workshop dates. The original static files are kept in the project root. Laravel serves the Blade pages and the assets under `public/`.

## Run locally

You need PHP 8.2 or newer with `pdo_pgsql` enabled, Composer, and PostgreSQL. On Windows with XAMPP, use the XAMPP shell or add `C:\xampp\php` to your PATH.

1. Run `composer install` in the project root.
2. For a new setup, copy `.env.example` to `.env` and run `php artisan key:generate`. In PowerShell, use `Copy-Item .env.example .env`.
3. Create a PostgreSQL database, for example `techconnect_workshop`, and set `DB_CONNECTION=pgsql` in `.env`.
4. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to match your server. You can also set `DATABASE_URL` to a PostgreSQL connection URL. When set, it takes precedence over the individual connection settings.
5. For an empty application, run `php artisan migrate`. For the local demo, import `database.sql` into a fresh, empty database instead. For example, run `psql -U postgres -d techconnect_workshop -v ON_ERROR_STOP=1 -f database.sql`. The export includes the Laravel migration records, so future `php artisan migrate` runs can apply only pending migrations.
6. Run `php artisan serve` and open `http://127.0.0.1:8000`.

The local demo accounts are `attendee@example.test` and `guest@example.test`. Both use the password `password`.

The Laravel web document root is `public/`.

### Existing MySQL installations

To continue using MySQL locally, enable `pdo_mysql`, set `DB_CONNECTION=mysql`, and use your existing MySQL connection details. For a fresh MySQL demo, `database/mysql.sql` is the standalone schema and sample data export. Use the export with an empty demo database and use `php artisan migrate` to initialize a separate empty MySQL database. Moving existing MySQL records to PostgreSQL requires a separate data transfer.

## Deploy on Render

Create a **Render Postgres** database and a **Docker Web Service** in the same region. Connect the GitHub repository and select `main`. Leave the Docker Command empty for a single-instance service. The Dockerfile serves `public/` with Apache and listens on Render's `PORT`.

Set these values on the **web service** under **Environment**.

| Variable | Value |
| --- | --- |
| `APP_KEY` | Output of `php artisan key:generate --show`. Keep the same key across deploys. |
| `APP_URL` | The service's HTTPS URL, such as `https://techconnect-workshop.onrender.com`. |
| `DB_CONNECTION` | `pgsql` |
| `DATABASE_URL` | The **Internal Database URL** from the Render Postgres database's **Connect** menu. |
| `DB_SSLMODE` | `require` |
| `SESSION_SECURE_COOKIE` | `true` |

Keep `APP_KEY` and `DATABASE_URL` in Render's environment settings. Render supplies `RENDER` and the default `PORT` of `10000`. The image provides `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, and `LOG_CHANNEL=stderr`. File sessions can expire when Render replaces the container. Registrations remain in PostgreSQL.

At startup, the container runs `php artisan migrate --force --no-interaction` before Apache starts. It applies pending migrations and leaves existing rows intact. Use the SQL sample export only for a local demo. For a paid service with multiple instances, use the same migration command as the Render **Pre-Deploy Command** and set **Docker Command** to `apache2-foreground`, so migrations run once before the instances start.

## Walk through the code

| Team review stage | Where to look | What happens |
| --- | --- | --- |
| Original frontend in Blade | `resources/views/` and `public/style.css` | A shared Blade layout contains the header and footer. The home page keeps the existing sections. The create and edit screens share the original registration fields. |
| Routes and sessions | `routes/web.php` and `app/Http/Controllers/AuthController.php` | Named routes connect forms to controller actions. Sign-up validates the input and uses `Hash::make`. Login uses `Auth::attempt` and refreshes the session ID. Logout clears the session and refreshes the CSRF token. The built-in `auth` middleware protects registration routes. |
| Registration CRUD | `app/Http/Controllers/RegistrationController.php` | `store`, `index`, `update`, and `destroy` create, list, save changes to, and delete registrations. The controller queries through the signed-in user's relationship, so an ID owned by a different user returns 404. |
| Database tables and models | `database/migrations/` and `app/Models/` | `User::registrations()` defines a `hasMany` relationship. `Registration::user()` defines the inverse `belongsTo`. The `user_id` foreign key links each registration to its account. Selected workshops are stored together as a JSON array. |

Laravel validates submissions on the server and sends field errors back to Blade. Eloquent binds values when it queries the database, and Blade escapes displayed user input. The `@csrf` directive supplies a token for every write form, and `@method` lets the edit and delete forms reach PUT and DELETE routes.

## Test with your team

1. As a guest, open `/registrations` and confirm Laravel sends you to login. Try signing up with mismatched passwords and then with valid details. Log out, try an incorrect password, and then log in with the correct one.
2. Submit the home registration form with a valid name, email and ticket. Select two workshops. Check that My Registrations lists the saved data. Edit the record, clear the workshops, save it and check the new values. Delete the record and check the list again.
3. Submit a bad registration through the browser's developer tools or disable client validation temporarily. Check that the server displays errors and leaves the existing data intact.
4. Create another record, copy its edit URL, then log in as a second account. Check that its list excludes the first account's record and the first account's edit URL returns 404.
