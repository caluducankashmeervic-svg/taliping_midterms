@echo off
cd /d "%~dp0"

REM Ensure cache files exist
if not exist "bootstrap\cache\packages.php" (
    echo ^<?php return []; > bootstrap\cache\packages.php
)
if not exist "bootstrap\cache\services.php" (
    echo ^<?php return []; > bootstrap\cache\services.php
)

REM Start the server
php artisan serve
