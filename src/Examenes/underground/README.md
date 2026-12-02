# UNDERGROUND

Desarrollo Web en Entorno Servidor — 2DAWM

Desde el directorio que contiene docker-compose.yaml:

```sh
docker compose up -d --build
docker compose exec php composer install
```

- Aplicación: http://localhost:8080
- phpMyAdmin: http://localhost:8081

El autoload de `composer.json` asigna el espacio de nombres `Underground\` al directorio `src`. Las clases nuevas van en un subespacio, por ejemplo `Underground\Modelos`, para que se carguen solas.

El script SQL se ejecuta automáticamente al inicializar el volumen de MySQL por primera vez. Las plantillas contienen únicamente HTML estático de ejemplo.
exit