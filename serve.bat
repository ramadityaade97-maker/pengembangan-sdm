@echo off
REM Starts the dev server on http://127.0.0.1:8000
REM
REM Run this instead of `php artisan serve`.
REM
REM Why not artisan serve: it does not run the web server itself, it spawns a
REM second process (`php -S ... server.php`) and then sits in a loop waiting for
REM it. To stop that child it registers a Ctrl+C handler through
REM Illuminate\Console\Signals, which only works when the pcntl extension is
REM loaded. XAMPP ships no php_pcntl.dll and pcntl is Unix-only, so on this
REM machine `extension_loaded('pcntl')` is false, the handler is never
REM registered, and Ctrl+C only kills the parent. The `php -S` child keeps
REM running, keeps port 8000, and keeps answering requests - so the server
REM never really closes and every later run trips over the leftover process.
REM
REM Running `php -S` directly avoids the whole thing: one process, so Ctrl+C or
REM closing this window stops it for real.
REM
REM Trade-off vs artisan serve: no automatic restart when .env changes, and the
REM request log is PHP's own format rather than Laravel's. Neither matters for
REM local development - re-run this file after editing .env.
REM
REM If a Vercel command ever recreates .env.local, delete it first: because
REM APP_ENV=local, Laravel prefers .env.local over .env and the app then boots
REM with no APP_KEY and every page returns 500.

setlocal
cd /d "%~dp0"

REM Kill whatever is holding port 8000 - usually a `php -S` left over from a
REM previous run that was closed the wrong way - then wait for the release.
for /f "tokens=5" %%p in ('netstat -ano ^| findstr /R /C:"127.0.0.1:8000 .*LISTENING"') do (
    taskkill /F /PID %%p >nul 2>&1
)
timeout /t 1 /nobreak >nul

REM Open the browser only once the server has had a moment to bind.
start "" /b cmd /c "timeout /t 2 /nobreak >nul & start "" http://127.0.0.1:8000"

REM The working directory must be public/ so that PHP's built-in server serves
REM the document root the same way a real web server would.
cd /d "%~dp0public"
C:\xampp\php\php.exe -S 127.0.0.1:8000 "%~dp0vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"

REM Reached only after Ctrl+C. Nothing is left running at this point.
echo.
echo Server stopped.