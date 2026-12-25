@echo off
rem Mengunggah GarCep ke Vercel. Login dilakukan lewat browser, tidak ada kata sandi yang disimpan di sini.
cd /d "%~dp0"
set "PATH=%PATH%;C:\Program Files\nodejs;%APPDATA%\npm"
set VERCEL_TELEMETRY_DISABLED=1

rem Buang file versi lama yang sudah tidak dipakai
if exist "database\seeders\DriverSeeder.php" del /q "database\seeders\DriverSeeder.php"
if exist "database\seeders\PesananSeeder.php" del /q "database\seeders\PesananSeeder.php"
if exist "public\fonts\archivo.woff2" del /q "public\fonts\archivo.woff2"
if exist "public\fonts\onest.woff2" del /q "public\fonts\onest.woff2"

where node >nul 2>nul
if errorlevel 1 winget install -e --id OpenJS.NodeJS.LTS --accept-source-agreements --accept-package-agreements
node -e "process.exit(parseInt(process.versions.node)>=22?0:1)"
if errorlevel 1 (
  echo Node.js belum ada atau versinya di bawah 22. Pasang versi LTS dari nodejs.org, lalu ulangi.
  goto gagal
)

echo.
echo [1/4] Login Vercel
call npx -y vercel@latest whoami
if errorlevel 1 call npx -y vercel@latest login
if errorlevel 1 goto gagal

echo.
echo [2/4] Membuat project
if not exist .vercel\project.json call npx -y vercel@latest link --yes
if errorlevel 1 goto gagal

echo.
echo [3/4] Membuat database. Kalau ditanya paket, pilih yang Free.
if not exist .vercel\database-siap.txt call npx -y vercel@latest install neon --name garcep-db --no-env-pull
if errorlevel 1 goto gagal
echo siap> .vercel\database-siap.txt
if exist .vercel\kunci-siap.txt goto unggah
node -e "process.stdout.write('base64:'+require('crypto').randomBytes(32).toString('base64'))" | npx -y vercel@latest env add APP_KEY --environment production --yes
if errorlevel 1 goto gagal
echo siap> .vercel\kunci-siap.txt

:unggah

echo.
echo [4/4] Mengunggah web, tunggu beberapa menit
call npx -y vercel@latest deploy --prod --yes --logs
if errorlevel 1 goto gagal
echo.
echo SELESAI. Link web ada di baris Production atau Aliased di atas.
pause
goto :eof

:gagal
echo.
echo Berhenti karena ada error di atas. Screenshot jendela ini.
pause
