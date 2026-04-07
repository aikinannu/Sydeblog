@echo off
REM Windows build helper: runs npm install if available, otherwise falls back to PHP minifier
where npm >nul 2>&1 || (
  echo npm not found. Please install Node.js and npm, or the script will use the PHP fallback.
  goto :fallback
)
npm install
npm run build
goto :end
:fallback
php tools/minify_fallback.php
:end

necho Build finished.