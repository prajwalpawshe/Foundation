@echo off
rem Opens a temporary WordPress on this computer with the theme installed. Needs Node.js and internet.
rem Anything added here is only a trial and disappears when this window is closed.
cd /d "%~dp0"
echo Starting. This takes about a minute. When it says "Ready", open http://127.0.0.1:9470 in your browser.
call npx -y -p @wp-playground/cli@3.1.72 wp-playground-cli server --port 9470 --login --blueprint preview-blueprint.json --mount-dir "%~dp0ambedkar-sanstha" /wordpress/wp-content/themes/ambedkar-sanstha
pause
