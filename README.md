# API TestLab

A personal REST API testing tool built with PHP, MySQL, JavaScript and Bootstrap. Build a request in the browser, send it through PHP cURL, and inspect the status, headers, response body and timing in one workspace.

## Features

- **Request builder** — Use GET, POST, PUT, PATCH, DELETE, HEAD or OPTIONS with query parameters and custom headers.
- **Authentication** — Supply Basic credentials, a Bearer token or an API key in a header.
- **Response checks** — Check for HTTP 200, valid JSON, a non-empty body or a response under one second.
- **Dashboard and history** — Review request counts, average response time and recent requests.
- **API Playground** — Explore weather in Bareilly, random users, country details, sample products, simulated posts, GitHub profiles and exchange rates.

## Run locally with XAMPP

Use PHP 8.2 or later with cURL, PDO MySQL, OpenSSL and mbstring enabled. The interface loads Bootstrap and Bootstrap Icons from a CDN.

1. Place the project files in `C:\xampp\htdocs\API-Testing-Tool`. Confirm that `index.php` is directly inside this folder.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open [phpMyAdmin](http://localhost/phpmyadmin/), select **Import**, and choose [database.sql](database.sql). Run it once on a fresh installation. The script creates the `api_testlab` database and tables.
4. Copy [config.example.php](config.example.php) to `config.php`. Set the database host, username and password to match your local installation. Keep `local_only` enabled.
5. Open [API TestLab](http://localhost/API-Testing-Tool/) in your browser.

## First request

Test a read-only endpoint that is already on the example allowlist. No API key is needed.

1. Open the request builder and select **GET**.
2. Paste the URL below into the address field.

   ```text
   https://jsonplaceholder.typicode.com/posts/1
   ```

3. Under **Tests**, add the HTTP 200 and valid JSON checks. Click **Send**.
4. Look for **200 OK** and a JSON object with `id` equal to `1`. Open the response **Tests** tab to see whether both checks passed.

JSONPlaceholder simulates writes. Changes made through its API do not persist.

## Configuration and privacy

PHP sends requests from the machine running the application. Keep this installation private and test only services you have permission to use.

- To test your own API, add its hostname to `app.allowed_domains` in `config.php`. Keep the existing entries if you use the Playground.
- Keep passwords, tokens and API keys out of URLs and request names. Request history is stored in MySQL.
- Commit the example configuration only. The included `.gitignore` excludes `config.php`.
- GitHub Pages cannot run the PHP backend. For remote hosting, configure HTTPS and server-level authentication before enabling remote access.

## Known limitations

- **New Request** resets the current editor. Copy unsaved work before using it. Authorization fields may retain their values, so review them before switching APIs.
- **Developer Tools** includes JSON, URL, Base64, UUID and timestamp controls. JSON formatting and URL encoding or decoding have reported issues in this version.
- The request body panel and its editor share the same HTML ID. Body formatting and submission may be affected.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| Database setup message | Check that MySQL is running, the tables exist and the credentials in `config.php` are correct. |
| PHP cURL disabled | Enable `extension=curl` in the active `php.ini`, then restart Apache. |
| Destination rejected | Verify the hostname against the configured allowlist. |
| HTTP 429 | Wait for the rate limit window to reset. The example configuration allows 30 requests per minute. |

## Project files

| Path | Purpose |
| --- | --- |
| [index.php](index.php) | Request workspace, Playground and developer tools |
| [assets/app.js](assets/app.js) | Request handling, response views and test rules |
| [assets/app.css](assets/app.css) | Layout and themes |
| [api.php](api.php) | PHP endpoints and cURL execution |
| [lib.php](lib.php) | Database, session, CSRF, rate limiting and destination checks |
| [database.sql](database.sql) | MySQL schema and initial settings |
| [config.example.php](config.example.php) | Local configuration template |

## Author

[Sarthak Singhal](https://github.com/Sarthaksinghal00)
