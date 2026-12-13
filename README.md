# Taccuino romano

Esercizio Laravel di Robert Hosu. Le tre pagine condividono un layout Blade e un menu che usa i nomi delle rotte.

| Pagina | URL | Vista |
| --- | --- | --- |
| Homepage | `/` | `homepage.blade.php` |
| Pagina 1 | `/pagina-1` | `pagina-1.blade.php` |
| Pagina 2 | `/pagina-2` | `pagina-2.blade.php` |

## Avvio in PowerShell

Con PHP 8.3 o successivo e Composer, aprire la cartella del progetto ed eseguire:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Aprire http://127.0.0.1:8000. Per controllare le rotte usare `php artisan route:list`. Il foglio di stile è in `public/css` e viene servito direttamente da Laravel.
