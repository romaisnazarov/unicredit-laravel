# Unicredit Bank

> **Важно:** Локальная разработка происходит через Docker Compose. Все команды, описанные ниже, относятся к локальному окружению Docker.

---

## 🔹 Стек технологий

- **Backend:** PHP 8.4, Laravel 12, Laravel Orchid (админка)
- **Frontend:** Blade, Vue 3, Editor.js, Tailwind CSS, Bootstrap 5
- **Docker:** Docker Compose для локальной разработки
- **Queue / Scheduler:** Laravel Queue + Scheduler
- **Caching / Storage:** Redis
- **Version Control:** Git
- **DevOps:** Kubernetes
- **Спрайты и SVG:** Автоматическая генерация иконок и спрайтов через Artisan-команды

---

## 🔹 1. Инициализация проекта

### Копирование env

```bash
cp .env.example .env
```

### Запуск проекта через Makefile

```bash
make init
```

**Что делает команда `make init`:**

1. `down` — останавливает текущие контейнеры и удаляет orphan-контейнеры.
2. `pull` — подтягивает образы из репозитория.
3. `build` — собирает образы без использования кэша.
4. `up` — поднимает контейнеры в фоне (`-d`).

---

### Вход в CLI контейнер

```bash
make cli
```

Внутри контейнера:

```bash
composer install
php artisan migrate
```

---

## 🔹 2. Локальная разработка фронтенда

### Сборка фронтенда

```bash
make front
```

* Выполняется через `docker-compose.node.yml`.
* Устанавливаются npm-зависимости и собирается production-бандл.

---

## 🔹 3. Работа с версткой и SVG

### Команды:

```bash
php artisan icons:use-adapt
```

* Меняет стандартный `<svg><use ... /></svg>` на компонент `x-svg-use`.
* Сохраняет `class` и `slug`.

```bash
php artisan img:adapt {--with-source}
```

* Меняет `<img>` на компонент с сохранением `class` и ссылки.
* Опция `--with-source` также адаптирует `source srcset` в `picture`.

---

### Работа со спрайтом

```bash
php artisan sprite:load
```

* Билдит спрайт из ресурсного спрайта.
* По умолчанию обновляет существующие иконки в таблице `icons`.
* Для отключения обновления используйте `--without-update`.

При отображении спрайта будет взят за основу сбилженый спрайт и
либо выведен полностью, либо только использованные иконки на странице.

При редактировании иконок в административной панели - сбилженный спрайт будет автоматически обновляться.

**Использование в Orchid:**

* Для административной панели orchid разработано поле `IconSelect` - для наглядной выборки необходимых иконок для привязки.
  Внутри IconSelect будет подтягивать полный спрайт, если в административной панели иконки нужно отобразить в таблице
  то добавляем вручную `Layout::component(SvgSprite::class)` на каждый необходимый скрин.

```php
Layout::component(SvgSprite::class)
```

**В пользовательской части:**

* Вывод спрайта один раз в конце шаблона.
* Все `<svg><use></use></svg>` заменить на компонент `x-svg-use`.

---

## 🔹 4. Makefile — описание команд

| Команда       | Что делает                                                 |
| ------------- | ---------------------------------------------------------- |
| `init`        | Последовательно выполняет: `down`, `pull`, `build`, `up`   |
| `build`       | `docker compose build --no-cache`                          |
| `pull`        | `docker compose pull`                                      |
| `up`          | `docker compose up -d`                                     |
| `down`        | `docker compose down --remove-orphans`                     |
| `restart`     | `down` + `up`                                              |
| `cli`         | Вход в CLI контейнер: `docker exec -ti <project>-cli bash` |
| `php-public`  | Вход в публичный PHP контейнер                             |
| `php-private` | Вход в приватный PHP контейнер                             |
| `local-1`     | Локальный bash DC1                                         |
| `local-2`     | Локальный bash DC2                                         |
| `front`       | Сборка фронтенда через npm/webpack                         |

---

### Команды для Docker-локального кластера

| Команда                  | Что делает                                                   |
| ------------------------ | ------------------------------------------------------------ |
| `cluster-local-up`       | Поднимает локальный кластер (`docker-compose up -d --build`) |
| `cluster-local-down`     | Останавливает и удаляет контейнеры кластера                  |
| `cluster-local-bash-dc1` | Вход в CLI DC1                                               |
| `cluster-local-bash-dc2` | Вход в CLI DC2                                               |

### Команды для Docker-dev кластера

| Команда                    | Что делает                                                                      |
| -------------------------- | ------------------------------------------------------------------------------- |
| `cluster-dev-build`        | Сборка образов DC1/DC2 без кэша                                                 |
| `cluster-dev-restart`      | `cluster-dev-down` + `cluster-dev-up`                                           |
| `cluster-dev-up`           | Поднимает кластер dev (`docker-compose -f docker-dev/docker-compose.yml up -d`) |
| `cluster-dev-down`         | Останавливает кластер dev                                                       |
| `cluster-dev-bash-dc1`     | Вход в CLI DC1 кластера dev                                                     |
| `cluster-dev-bash-dc2`     | Вход в CLI DC2 кластера dev                                                     |
| `cluster-dev-bash-dc1-cmd` | Выполнение команды внутри CLI DC1 (`CMD`)                                       |
| `cluster-dev-bash-dc2-cmd` | Выполнение команды внутри CLI DC2 (`CMD`)                                       |

---

### Развёртывание в dev-кластере

```bash
make deploy-dev
```

Что делает:

1. Установка зависимостей composer.
2. Очистка компиляций.
3. Выполнение миграций `php artisan migrate --force`.
4. Сборка и обновление спрайта `php artisan sprite:load`.
5. Очистка кеша `php artisan optimize:clear`.
6. Перезапуск очередей `php artisan queue:restart`.
7. Прерывание schedule `php artisan schedule:interrupt`.
8. Перезагрузка кластера `cluster-dev-restart`.

---

## 🔹 5. Дополнительно

* Все зависимости проекта описаны в `composer.json` и `package.json`.
* Админка: Laravel Orchid.
* Фронтенд: Blade + Editor.js.
* Для Redis используется либо обычный клиент, либо Sentinel (для dev/prod окружений).

---
