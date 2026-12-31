OMKAR FIRE & SAFETY SOLUTION — LARAVEL WEBSITE
================================================

This is a multi-page Laravel 12 project. It is not a static HTML export.
Pages:
- /                 Home
- /company          Company profile and licence
- /services         Audits, installation, training, AMC
- /systems          Fire protection systems
- /experience       Training gallery and client logos
- /contact          Enquiry form (saved to storage/app/private/enquiries.csv)

REQUIREMENTS
------------
- PHP 8.2 or newer
- Composer 2
- PHP extensions required by Laravel 12 (including mbstring, openssl, pdo, tokenizer, xml, ctype, json, fileinfo)

RUN LOCALLY
-----------
1. Extract this ZIP.
2. Open a terminal in the extracted Omkar_Fire_Safety_Laravel folder.
3. Run:

   composer install
   copy .env.example .env        (Windows)
   cp .env.example .env          (macOS/Linux)
   php artisan key:generate
   php artisan serve

4. Open http://127.0.0.1:8000

On Windows PowerShell, use:
   Copy-Item .env.example .env

SHARED HOSTING / CPANEL
-----------------------
1. Upload the complete project to a folder outside public_html if your host permits.
2. Run `composer install --no-dev --optimize-autoloader` in the project folder using Terminal/SSH.
3. Copy .env.example to .env, set APP_ENV=production, APP_DEBUG=false, APP_URL to your domain, then run:
   php artisan key:generate
4. Set the domain's document root to this project's `public` folder.
5. Ensure `storage` and `bootstrap/cache` are writable by PHP (typically 775; follow your host's permissions guidance).
6. Do not expose the project root, .env, storage, or vendor folders directly on the web.

If your cPanel plan does not allow changing the document root, ask the hosting provider to point the domain to Laravel's `public` directory. Do not simply upload the entire Laravel project into public_html and expose it.

ENQUIRY FORM
------------
The contact form validates the submitted details and appends them to:
storage/app/private/enquiries.csv
This is intentionally private and not publicly downloadable. Back up this file and protect the storage directory. Email delivery is not enabled; configure Laravel mail and a notification workflow if email alerts are required.

DESIGN / MOTION
---------------
Includes responsive navigation, animated reveal-on-scroll cards, hover lift effects, image zoom, subtle hero pointer parallax, animated decorative rings, and reduced-motion accessibility support.

CONTENT NOTE
------------
Business information, images and client logos were retained/adapted from the supplied website ZIP. Confirm phone numbers, licence details, service scope, image permissions and client-logo usage before publishing.

GITHUB + RAILWAY / RENDER DEPLOYMENT (DOCKER)
--------------------------------------------
This ZIP now includes a Dockerfile, Railway configuration, Render Blueprint and startup script.

1. Extract the project and push the contents of `Omkar_Fire_Safety_Laravel` to a GitHub repository.
2. On Railway: create a project from the GitHub repo. Railway detects `railway.toml` and builds with the Dockerfile.
3. On Render: choose New > Blueprint and connect the repo (or create a Docker web service using the included Dockerfile).
4. Set `APP_URL` to the deployed HTTPS URL. Set `APP_ENV=production`, `APP_DEBUG=false`, and use a secure `APP_KEY` (Render Blueprint generates one; Railway can generate one with `php artisan key:generate --show` and set it as a secret variable).
5. Deploy, then verify `/`, `/company`, `/services`, `/systems`, `/experience`, `/contact`, and `/up`.

IMPORTANT: The enquiry form writes to `storage/app/private/enquiries.csv`. Railway/Render container filesystems may be ephemeral, so form entries can be lost during redeploy/restart unless you attach persistent storage or change the form to a database/email workflow. This project currently does not require a database for its pages.
