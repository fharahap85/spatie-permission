1. Composer Install

2. cp .env.example .env
    Atur database

    Ubah session dari database jadi file

3. npm instal / npm audit fix

4. npm run build

5.  composer require spatie/laravel-permission

6. php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

7. php artisan migrate

8. php artisan db:seed --class=SuperAdminSeede

9. php artisan key:generate