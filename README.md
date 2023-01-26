****# Health

## Llaves RSA para JWT
- Para desarrollo, crear una carpeta auth_keys y adentro de ella ejecutar los sguientes comandos.
- `ssh-keygen -t rsa -b 4096 -m PKCS8 -f jwtRS256`
- `ssh-keygen -e -m PKCS8 -f jwtRS256 > jwtRS256.pub`
- apuntar variables de entorno **JWT_PUBLIC_KEY** y **JWT_PRIVATE_KEY** a las llaves publica y privada respectivamente, tener en cuenta que se debe usar el formato 'file://', y que la ruta de las carpeta es absoluta. Revise archivo .env.example.
- en caso de configurar una contraseña en la llave utilizar la variable de entorno **JWT_PASSPHRASE** con la contraseña respectiva

## Instalación

- `composer install`
- `php artisan key:generate`
- `php artisan jwt:secret`
- `php artisan migrate --seed`
- `php artisan storage:link`

## Serve app
`php -S localhost:{port} -t public`

## Logs
- `http://{endpoint}/logs`

## Servicios necesarios
- API de **CIU** {master}
- API de **RRHH** {master}
- API de **NOTIFICACIONES** {master}

## Diccionario de datos
https://montechelocomco-my.sharepoint.com/:f:/g/personal/jair_c_montechelo_com_co/EtURahoFUtRAi4MMYWKcHiMBVVTguSwNHwrR6L6CgvLgBg?e=yiTnFQ

## Documentación de APIS
[![Run in Postman](https://run.pstmn.io/button.svg)](https://www.getpostman.com/collections/dc3f0b72bb05c21f2302)






