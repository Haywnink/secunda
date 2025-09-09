# Справочник Организаций / Зданий / Деятельностей (REST API)

REST API со статическим API-ключом.
Функции: список зданий, фильтрация организаций по зданию и видам деятельности (c учётом вложенности до 3 уровней), поиск по названию, геопоиск (радиус/прямоугольник), карточка организации по ID. Документация — Swagger UI.

## Требования

* Docker Desktop
* Git, Make (необязательно)

## Быстрый старт

```bash
# 1) Клонируйте проект и перейдите в папку
git clone <repo-url> secunda
cd secunda

# 2) Скопируйте .env
cp .env.example .env

# 3) Убедитесь, что в .env заданы ключ и доступы к БД (см. ниже)
#    APP_KEY можно сгенерировать после поднятия контейнеров

# 4) Поднимите контейнеры
docker compose up -d --build

# 5) Сгенерируйте APP_KEY
docker compose exec app php artisan key:generate --force

# 6) Выполните миграции и заполните тестовыми данными
docker compose exec app php artisan migrate --seed

# 7) (Опционально) Перегенерируйте Swagger
docker compose exec app php artisan l5-swagger:generate
```

* Приложение: `http://localhost:8000`
* Swagger UI: `http://localhost:8000/api/documentation`

**В каждый запрос нужно передавать заголовок:**

```
X-API-KEY: <ваш ключ из .env (API_KEY)>
```

## Конфигурация окружения

Пример ключевых настроек `.env`:

```dotenv
APP_NAME=Secunda
APP_ENV=local
APP_KEY=            # оставьте пустым и сгенерируйте командой key:generate
APP_DEBUG=true
APP_URL=http://localhost

# Статический API-ключ (используется в заголовке X-API-KEY)
API_KEY=secret-key

# MySQL (контейнер db в docker-compose)
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=secunda
DB_USERNAME=secunda
DB_PASSWORD=secunda
```

> В `docker-compose.yml` БД проброшена наружу на порт `3307`, но из PHP-контейнера доступ идёт на хост `db:3306`.

## Эндпоинты

Все ответы — JSON. Пагинация через стандартные поля Laravel `paginate()`.

* `GET /api/buildings` — список зданий (+ `organizations_count`)
* `GET /api/organizations` — список организаций

    * Параметры фильтрации:

        * `building_id` — по ID здания
        * `activity` — по **названию** вида деятельности (например, `Еда`)
* `GET /api/organizations/{id}` — карточка организации
* `GET /api/organizations/search?q=` — поиск организаций по названию (LIKE)
* `GET /api/organizations/near?lat=&lng=&radius_km=` — геопоиск по радиусу (км)
* `GET /api/organizations/near?min_lat=&max_lat=&min_lng=&max_lng=` — геопоиск в прямоугольнике
* `GET /api/activities/{activity}/organizations` — организации по виду деятельности **по ID** (`{activity}` — ID); включает потомков до 3 уровней

**Ограничение вложенности видов деятельности:** до 3 уровней.

## Примеры запросов (curl)

```bash
# Заголовок с ключом:
-H "X-API-KEY: secret-key"

# Список зданий
curl -H "X-API-KEY: secret-key" http://localhost:8000/api/buildings

# Организации в конкретном здании
curl -H "X-API-KEY: secret-key" "http://localhost:8000/api/organizations?building_id=1"

# Организации по виду деятельности (по НАЗВАНИЮ, напр. 'Еда')
curl -H "X-API-KEY: secret-key" "http://localhost:8000/api/organizations?activity=Еда"

# Организации по виду деятельности (по ID, с учётом потомков)
curl -H "X-API-KEY: secret-key" "http://localhost:8000/api/activities/1/organizations"

# Поиск по названию
curl -H "X-API-KEY: secret-key" "http://localhost:8000/api/organizations/search?q=ООО"

# Геопоиск по радиусу (Москва, Охотный ряд ~55.7539, 37.6208)
curl -H "X-API-KEY: secret-key" "http://localhost:8000/api/organizations/near?lat=55.7539&lng=37.6208&radius_km=2"

# Геопоиск в прямоугольнике
curl -H "X-API-KEY: secret-key" "http://localhost:8000/api/organizations/near?min_lat=55.74&max_lat=55.77&min_lng=37.58&max_lng=37.64"

# Карточка организации по ID
curl -H "X-API-KEY: secret-key" http://localhost:8000/api/organizations/1
```

## Документация API (Swagger)

* UI: `http://localhost:8000/api/documentation`
* Генерация: `docker compose exec app php artisan l5-swagger:generate`

В проекте описаны:

* `@OA\Info`, `@OA\SecurityScheme(api_key через X-API-KEY)`,
* аннотации для маршрутов и тегов контроллеров.

## Полезные команды

```bash
# Очистить кэши Laravel
docker compose exec app php artisan optimize:clear

# Логи nginx
docker compose logs -f web

# Логи PHP-FPM / приложения
docker compose logs -f app

# Пересобрать и перезапустить
docker compose down -v
docker compose up -d --build
```
