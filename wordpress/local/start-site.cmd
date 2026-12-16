@echo off
rem HST Medical local WordPress test site (WordPress Playground). Open http://127.0.0.1:9400 once it says Ready.
rem Theme and mu-plugin come straight from this repo; the WordPress install, database and node packages
rem live in the runtime folder (default %USERPROFILE%\ClaudeWork\hst-wp, set HST_WP_RUNTIME to change).
setlocal
if "%HST_WP_RUNTIME%"=="" set "HST_WP_RUNTIME=%USERPROFILE%\ClaudeWork\hst-wp"
set "REPO_WP=%~dp0.."
if not exist "%HST_WP_RUNTIME%\tools\node_modules" (
  mkdir "%HST_WP_RUNTIME%\tools" 2>nul
  copy /y "%~dp0package.json" "%HST_WP_RUNTIME%\tools\" >nul
  copy /y "%~dp0package-lock.json" "%HST_WP_RUNTIME%\tools\" >nul
  pushd "%HST_WP_RUNTIME%\tools" && call npm ci && popd
)
if not exist "%HST_WP_RUNTIME%\site" mkdir "%HST_WP_RUNTIME%\site"
cd /d "%HST_WP_RUNTIME%\tools"
node node_modules/@wp-playground/cli/wp-playground.js server --port=9400 --login --blueprint="%~dp0blueprint.json" --mount-dir-before-install "%HST_WP_RUNTIME%\site" "/wordpress" --mount-dir "%REPO_WP%\theme\hst" "/wordpress/wp-content/themes/hst" --mount-dir "%~dp0mu-plugins" "/wordpress/wp-content/mu-plugins" --wordpress-install-mode=install-from-existing-files-if-needed
