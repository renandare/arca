# Arca Dev

## Installation

Please check the official laravel installation guide for server requirements before you start. [Official Documentation](https://laravel.com/docs/6.x/installation#server-requirements)


Clone the repository

    git clone https://github.com/renandare/arca.git

Switch to the repo folder

    cd arca

Install all the dependencies using composer

    composer install

Copy the example env file and make the required configuration changes in the .env file

    cp .env.example .env

Generate a new application key

    php artisan key:generate

Run the database migrations and seeders (**Set the database connection in .env before migrating**)

    php artisan migrate:refresh --seed
    
Start the local development server

    php artisan serve

You can now access the server at http://localhost:8000

**TL;DR command list**

    git clone https://github.com/renandare/arca.git
    cd arca
    composer install
    cp .env.example .env
    php artisan key:generate
    
**Make sure you set the correct database connection information before running the migrations** [Environment variables](#environment-variables)

    php artisan migrate:refresh --seed
    php artisan serve

**If you wanna run this project using docker**

    docker run --name mysql -p 3306:3306 -e MYSQL_ALLOW_EMPTY_PASSWORD=yes -d mysql:5
    docker run -p 8000:80 --link mysql:mysql -v $pwd/:/var/www/localhost/htdocs 
    -v $pwd/storage/logs:/var/log/nginx --name arca -d adrianoluis/laravel
    docker exec -it arca php artisan serve

**Admin info**

    URL: /admin
    Login: admin@arcasolutions.com.br
    pass: admin
    
After all, Enjoy!
