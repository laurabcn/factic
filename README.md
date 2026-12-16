# factic

`repartir(int $total, array $pesos): array` reparteix una quantitat entera entre
clients segons uns pesos, pel mètode del residu més gran. La suma del resultat
sempre és igual al total.

```php
repartir(10, ['A' => 0.5, 'B' => 0.3, 'C' => 0.2]); // ['A' => 5, 'B' => 3, 'C' => 2]
repartir(10, ['A' => 1, 'B' => 1, 'C' => 1]);       // ['A' => 4, 'B' => 3, 'C' => 3]
```

## Tests

Els tests s'executen dins de Docker, així que només cal tenir
[Docker](https://docs.docker.com/get-docker/) i `make`. No cal instal·lar PHP.

```sh
make test
```

Aquesta comanda construeix la imatge (PHP 8.3 + Composer), instal·la les
dependències i executa PHPUnit 11 sobre `RepartirTest.php`.

### Altres comandes

| Comanda      | Què fa                                                  |
|--------------|---------------------------------------------------------|
| `make build` | Construeix la imatge Docker                             |
| `make test`  | Instal·la les dependències i tira els tests             |
| `make shell` | Obre una shell dins del contenidor                      |
| `make clean` | Esborra `vendor/`, `composer.lock` i `.phpunit.cache`   |

### Sense Docker

Amb PHP >= 8.3 i Composer instal·lats en local:

```sh
composer install
vendor/bin/phpunit RepartirTest.php --testdox
```
