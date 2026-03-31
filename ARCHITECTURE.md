## Обзор

- **Стек**: Laravel 12 (PHP 8.4), Orchid Platform (админ), Redis/Redis Sentinel, OpenSearch, LDAP/Keycloak, Prometheus client, Scribe (API-доки), Webpack Mix.
- **Модульность**: прикладная логика вынесена в `packages/*` (mono-repo), `app/` – тонкий слой (wire-up, observers, контекст).
- **Скоупы приложения**: переключение PUBLIC/PRIVATE/FULL через `config/app.php` → `app.scope` (влияет на провайдеры/маршруты/Orchid).

---

## Архитектура

**Пользователи системы:**
- 👥 Пользователи (публичный сайт) → HTTP/HTTPS → Unicredit Bank Application
- 👨‍💼 Администраторы (контент-менеджеры) → HTTPS (platform.*) → Unicredit Bank Application
- 🌐 Внешние системы (API курсов валют, банкоматы, отделения) → REST API → Unicredit Bank Application

**Основное приложение:**
- 🏦 **Unicredit Bank Laravel Application** (публичный сайт + админ-панель)

**Внешние зависимости:**

1. **Аутентификация:**
   - 🔐 Keycloak (SSO аутентификация) ← OAuth/OIDC ← Application
   - 📁 LDAP (каталог пользователей) ← LDAP протокол ← Application

2. **Хранилища данных:**
   - 🗄️ PostgreSQL (основная БД) ← SQL ← Application
   - ⚡ Redis (кэш, сессии, очереди) ← Redis протокол ← Application
   - 🔍 OpenSearch (поиск и логи) ← REST API ← Application

3. **Мониторинг и безопасность:**
   - 📊 SIEM (SOC система, аудит логи) ← UDP Syslog ← Application
   - 📈 Prometheus (метрики) ← Metrics ← Application
   - 📊 Grafana (визуализация) ← Metrics ← Prometheus

---

## Структура репозитория

- `app/` — сервис-провайдеры приложения, observers, Orchid примеры.
- `packages/` — доменные и инфра-модули:
    - `main-kernel` — композиция провайдеров, очереди, fallback Redis, события, базовые экраны Orchid.
    - `auth-platform` — Keycloak/LDAP, мультипровайдер авторизации, экраны/ролевая модель.
    - `page-builder` — публичные страницы, секции, репозитории, маршрутизация, предпросмотр.
    - `various-content` — доменные сущности (Новости, Документы, Баннеры и т.д.), контент-миграции, вьюшки.
    - `monitor` — аудит/мониторинг job-ов, экраны Orchid, интеграция с OpenSearch/UDP-сислог.
    - `exchange-rates`, `icons`, `atm-offices`, `nestedset`, `metrics`, `model-action`, `history`, `migrator` — вспомогательные пакеты.
- `config/*` — платформа, очереди, кеш, сессии, LDAP, OpenSearch, метрики и т.д.
- `docker*/` — окружения (nginx, php-fpm/cli, grafana, prometheus, redis, ldap, supervisor).

---

## Слои

### Тонкий слой приложения (`app/`)
- `AppServiceProvider`: регистрирует `Tech\Auth\Platform\Http\Context\Context` и макрос `Request::getContext()`.
- `ModelObserverServiceProvider`: в dev окружениях вешает `GlobalModelObserver` на мигрированные модели и пишет SQL через `ContentChangeService`.

### Ядро и композиция (`packages/main-kernel`)
- `MainKernelServiceProvider` агрегирует провайдеры доменов и инфраструктуры. При `PRIVATE/FULL` включает Orchid Foundation, мигратор и историю. Регистрирует команды (sitemap, reindex, т.д.).
- `RoutePublicMainKernelServiceProvider` — базовый провайдер публичных маршрутов (включается только при `PUBLIC/FULL`); конкретные модули переопределяют `registerRoutes()`.
- `EventServiceProvider` — слушатели событий очередей: processing/processed/released-after-exception/failed.
- `PlatformProvider` (Orchid) — меню, ресурсы, экраны (Главная/Changelog, Content Migration в dev), API загрузки редактора.
- Очереди:
    - `QueueServiceProvider` добавляет коннектор `dc_database`.
    - `Queue/DatabaseQueue` — расширение очереди БД с поддержкой колонок `dc`/`dc_executor`, выборка job-ов с учётом `DC_NAME` и мульти-DC публикация, опция «первый свободный воркер».
- `RedisFallbackServiceProvider` — graceful degradation: при недоступности Redis переключает `cache/session/queue` на fallback-драйверы.

### Админ-платформа (Orchid)
- Конфиг `config/platform.php`: домены (`platform.domain`, `available_domains`), порт, префикс, middleware-стеки для public/private, ресурсы (`/js/dashboard.js`), workspace, поиск, provider = `Tech\MainKernel\Providers\PlatformProvider`.
- В `PRIVATE/FULL` через `FoundationPlatformServiceProvider` поднимаются алиасы `Dashboard`/`Alert` и экраны.
- Аутентификация: маршруты логина/SSO в `auth-platform` (см. ниже).

### Аутентификация/авторизация (`packages/auth-platform`)
- Поддержка Keycloak (Socialite) и LDAP, мультипровайдер `multi-provider` для AuthManager.
- Миграции (внешние роли, ключи), события/слушатели для пользователей и ролей, экраны Orchid и фильтры.
- `AuthPlatformRouteServiceProvider`: приватные маршруты логина `platform/login`, callback-и, throttle, lock.

### Публичная часть: Page Builder и контент
- `page-builder`:
    - Модели страниц/секций, репозитории, сервисы, платформенные экраны.
    - `RoutePublicServiceProvider`: публичные маршруты строятся динамически из кэша `PageBuilderService` с префиксом локали, throttle, предпросмотр по защищённой ссылке, выход из режима редактора.
- `various-content`:
    - Регистрация большого набора контент-миграций (новости, документы, бенефиты, программы, SEO, словари и т.д.).
    - Регистрация секций/вьюх для Page Builder (NewsListView, SearchView, BannerView, Breadcrumbs и др.).
    - Регистрация дерева связей (виртуальные деревья для баннеров и секций).

### Поиск (OpenSearch)
- `config/opensearch.php`: `hosts` и список глобально индексируемых моделей (Documents, News, PageBuilder).
- В `main-kernel` — jobs на индексирование/переиндексацию (в т.ч. пакетные), провайдер `OpenSearchServiceProvider`.

### Поиск в админ панели (Orchid Scout)
- Реализована собственный механизм поиска в админ. панели, [ScoutUuidDatabaseEngine.php](packages/main-kernel/src/Services/ScoutUuidDatabaseEngine.php)
- Реализована базовый класс для представления данных, [BasePresenter.php](packages/main-kernel/src/Presenters/BasePresenter.php)
- Добавлена миграция для хранения иднексов для поиска, [2025_11_08_123549_create_scout_index_table.php](database/migrations/2025_11_08_123549_create_scout_index_table.php)
- Реализован поиск для моделей:
  - [PageBuilderPresenter.php](packages/page-builder/src/Presenters/PageBuilderPresenter.php)
  - [DocumentPresenter.php](packages/various-content/src/Presenters/DocumentPresenter.php)

#### План выката
- Добавить ENV значение
  - `SCOUT_DRIVER=uuid_database`
- Накатить миграцию, для создания таблиц
- Выполнить команду для индексации данных
  - `php artisan scout:import \Tech\Page\Builder\Model\PageBuilders\PageBuilder`
  - `php artisan scout:import \Tech\Various\Content\Models\Documents\Document`

### Метрики и мониторинг
- `config/metrics.php`: драйвер хранения метрик (`memory|redis`), настройки Redis (с поддержкой Sentinel), список наблюдаемых очередей.
- Пакет `monitor`:
    - Аудит: события доступа/аутентификации/ролей, listener-ы, фоновые jobs.
    - Логирование: OpenSearch/UDP-сислог (PlainSyslogUdpHandler), KeyValue форматтер.
    - Модели мониторинга job-ов, экраны Orchid: failed jobs, процессы отчётов, серверные команды.

### Интеграции с LDAP/Keycloak
- `config/ldap.php`: SSL/TLS/SASL опции, кэш запросов, логирование, переменные окружения для подключения.
- `auth-platform` добавляет Socialite-провайдер Keycloak и маршруты аутентификации админ-панели.

### Конфигурация и окружения
- `config/app.php`: `force_https`, `scope` (PUBLIC/PRIVATE/FULL), `dc_name`/`dc_names`, стандартные `env`, `debug`, `url`, локали, ключи, maintenance.
- Fallback-драйверы для кеша/сессий/очередей активируются автоматически при падении Redis.
- Docker-окружения: prod/dev/local с Nginx/Php-FPM/Redis/LDAP/Grafana/Prometheus/Supervisor; `ENV_DESCRIPTION.md` с параметрами.

### Роутинг
- Корневые `routes/web.php` и `routes/console.php` — минимальны; реальная маршрутизация делегирована пакетам-провайдерам.
- Публичные маршруты: `page-builder` (динамические пути, локали, предпросмотр).
- Приватные маршруты админки: Orchid (`PlatformProvider`) + `auth-platform` (login/SSO).

### Тесты и качество
- Юнит-тесты в пакетах и `tests/`.
- Статический анализ: PHPStan (`phpstan.neon`), форматирование: Pint (`pint.json`).
- IDE-хелперы сгенерированы (`_ide_helper.php`, `_ide_helper_models.php`).

---

## Потоки данных

- Публичный HTTP:
    1) Запрос → middleware (`web`, cookies, CSRF, secure headers, localization, public token) → PageBuilderController → сервисы/репозитории контента → вьюхи/секции.
- Админ HTTP:
    1) Запрос на `platform.*` (домен/порт из `config/platform.php`) → middleware Orchid + свои (домен, сессия, локализация, доступ) → экраны/формы.
- Очереди/асинхрон:
    - Индексация OpenSearch, генерация sitemap, аудит/метрики, длительные операции. Публикация job-ов с учётом DC; мониторинг в метриках и экранах `monitor`.

### Диаграмма последовательности: публичный запрос

**Шаги обработки публичного HTTP-запроса:**

```
1. 👤 Пользователь
   └─> HTTP GET /ru/about
       └─> 🌐 Load Balancer

2. 🌐 Load Balancer
   └─> Health check /healthz
       └─> 📡 Nginx

3. 📡 Nginx
   └─> Request с локализацией
       └─> 📱 PHP-FPM (PUBLIC scope)

4. 📱 PHP-FPM
   ├─> Middleware: web, CSRF, locale
   └─> RoutePublicServiceProvider
       └─> 📄 PageBuilder

5. 📄 PageBuilder
   └─> Проверка кэша
       ├─> ⚡ Redis: Получить кэш страницы
       │
       ├─> [Кэш найден]
       │   └─> ⚡ Redis возвращает кэшированную страницу
       │
       └─> [Кэш не найден]
           ├─> 🗄️ PostgreSQL: SELECT страница + секции
           │   └─> Получены данные страницы
           │
           ├─> 📚 Various Content: Получить контент секций
           │   ├─> 🗄️ PostgreSQL: SELECT новости, документы, баннеры
           │   └─> Получен агрегированный контент
           │
           ├─> ⚡ Redis: Сохранить в кэш
           └─> Рендер страницы

6. 📱 PHP-FPM
   └─> HTML ответ
       └─> 📡 Nginx

7. 📡 Nginx
   └─> HTTP Response
       └─> 🌐 Load Balancer
           └─> 👤 Пользователь: Страница отображена
```

### Диаграмма последовательности: админ-панель (Orchid)

**Шаги обработки запроса в админ-панель:**

```
1. 👨‍💼 Администратор
   └─> HTTPS GET platform.domain/login
       └─> 🔒 Admin Web Server

2. 🔒 Admin Web Server
   └─> Request на platform.* домен
       └─> 📱 PHP-FPM (PRIVATE scope)

3. 📱 PHP-FPM
   ├─> Middleware: CheckAdminDomainMiddleware
   └─> AuthPlatformRouteServiceProvider
       └─> 🔐 Auth Platform

4. 🔐 Auth Platform
   └─> Redirect к SSO
       └─> 🔑 Keycloak

5. 🔑 Keycloak
   └─> Форма входа
       └─> 👨‍💼 Администратор

6. 👨‍💼 Администратор
   └─> Учетные данные
       └─> 🔑 Keycloak

7. 🔑 Keycloak
   └─> OAuth callback с токеном
       └─> 🔐 Auth Platform

8. 🔐 Auth Platform
   ├─> 🗄️ PostgreSQL: Создать/обновить пользователя
   ├─> ⚡ Redis: Сохранить сессию
   └─> Авторизован
       └─> 📱 PHP-FPM

9. 📱 PHP-FPM
   └─> PlatformProvider
       └─> 🎨 Orchid Platform

10. 🎨 Orchid Platform
    ├─> 🗄️ PostgreSQL: Загрузить меню, экраны
    ├─> ⚡ Redis: Кэш конфигурации
    └─> Dashboard HTML
        └─> 📱 PHP-FPM

11. 📱 PHP-FPM
    └─> Response
        └─> 🔒 Admin Web Server
            └─> 👨‍💼 Администратор: Админ-панель отображена
```

### Диаграмма последовательности: обработка очереди

**Шаги обработки фоновых задач:**

```
1. 📱 Application
   └─> INSERT job (dc=dc1)
       └─> 📊 Jobs Table (PostgreSQL)
           Примечание: Колонки: dc, dc_executor

2. ⚙️ Queue Worker (DC1)
   └─> SELECT * WHERE dc=dc1 OR (dc=null AND executor=null)
       └─> 📊 Jobs Table
           └─> Job получен

3. ⚙️ Queue Worker (DC1)
   └─> Обработка job
       ├─> 🔍 OpenSearch: Индексация документа
       │   └─> Успех
       │
       ├─> 👁️ Monitor: Событие: job processed
       │   └─> Записать метрики
       │
       └─> 📊 Jobs Table: UPDATE job SET status=completed

4. [Сценарий: Job failed]
   ├─> ⚙️ Queue Worker (DC1)
   │   └─> UPDATE job SET attempts++, failed_at
   │       └─> 📊 Jobs Table
   │
   ├─> Failover: другой DC может взять задачу
   │
   └─> ⚙️ Queue Worker (DC2)
       ├─> SELECT failed job
       └─> Retry с экспоненциальной задержкой
```

---

## Ключевые расширения

- Собственная очередь БД с DC-aware маршрутизацией и режимом «первый свободный воркер».
- Redis fallback-провайдер для повышенной отказоустойчивости.
- Глобальные Model Observers только в dev для фиксации изменений контента и SQL.
- Включение Orchid Foundation только при `PRIVATE/FULL`.

### Контейнерная диаграмма (C4 Level 2)

**Публичная зона:**
- 🌐 Web Server (Nginx/Angie, APP_SCOPE=public)
  └─> 📱 PHP-FPM Public (Laravel Application, PUBLIC scope)

**Приватная зона:**
- 🔒 Admin Web Server (Nginx, platform.* domain)
  └─> 📱 PHP-FPM Private (Laravel Application, PRIVATE scope, Orchid Platform)

**Фоновые задачи:**
- ⚙️ Queue Worker (CLI, APP_SCOPE=full)
- 📅 Scheduler (CLI, Cron jobs)

**Пакеты приложения:**
- 📦 main-kernel (провайдеры, очереди, события)
- 🔐 auth-platform (Keycloak/LDAP, роли)
- 📄 page-builder (публичные страницы, секции)
- 📚 various-content (новости, документы, баннеры)
- 👁️ monitor (аудит, метрики, логи)

**Взаимосвязи:**

```
Публичная зона использует:
├─> 📦 main-kernel
├─> 📄 page-builder
├─> 📚 various-content
├─> 🗄️ PostgreSQL (основная БД)
├─> ⚡ Redis (кэш, сессии)
└─> 🔍 OpenSearch (поиск, логи)

Приватная зона использует:
├─> 📦 main-kernel
├─> 🔐 auth-platform
├─> 👁️ monitor
├─> 🗄️ PostgreSQL
├─> ⚡ Redis
├─> 🔍 OpenSearch
├─> 🔐 Keycloak (SSO)
└─> 📁 LDAP

Фоновые задачи используют:
├─> 📦 main-kernel
├─> 📄 page-builder
├─> 📚 various-content
├─> 👁️ monitor
├─> 🗄️ PostgreSQL
├─> ⚡ Redis
├─> 🔍 OpenSearch
└─> 📊 SIEM (аудит логи)

Резервирование:
⚡ Redis ──fallback──> 💾 File|Database (сессии)
```

---

## Настройки для интеграции/деплоя

- `APP_SCOPE` → PUBLIC/PRIVATE/FULL (влияет на провайдеры/маршруты/Orchid).
- OpenSearch: `OS_HOSTS`, список моделей (при необходимости расширить).
- Redis/Sentinel: переменные клиента и sentinel, а также fallback-конфиги cache/session/queue.
- LDAP/Keycloak: хосты/сертификаты, client-id/secret/realm для SSO.
- Admin: `PLATFORM_*` (домен/порт/префикс), guard.
- DC: `DC_NAME`, `ALL_DC_NAMES`; наличие столбца `dc` в таблице `jobs`.

---

## Схема резервирования для обеспечения непрерывного функционирования

### Цели и SLO
- **RTO**: ≤ 15 минут для критичных пользовательских функций (публичный сайт, авторизация в админке).
- **RPO**: ≤ 5 минут для контента и очередей (за счёт периодических бэкапов БД и репликации OpenSearch).
- **Доступность**: публичная зона — целевая 99.9% на период отчётности; админ-зона — 99.5%.

### Топология и домены отказоустойчивости
- **Multi-DC актив‑актив**: переменные `DC_NAME` и `ALL_DC_NAMES` определяют узлы кластера. Приложение и воркеры развернуты в каждом DC.
- **Зоны отказа**: веб-слой, очередь/воркеры, кэш/сессии, поиск, БД, файловое хранилище.
- **APP_SCOPE**: `PUBLIC/PRIVATE/FULL` — контролирует включение провайдеров/маршрутов; позволяет независимо рестартовать публичный и приватный контуры.

### Диаграмма развертывания Multi-DC

```
┌─────────────────────────────────────────────────────────────────┐
│                    🌐 Load Balancer (L7)                        │
│              Health checks: /healthz на оба DC                  │
└───────────────────────┬─────────────────────────────────────────┘
                        │
        ┌───────────────┴───────────────┐
        │                               │
        ▼                               ▼
┌──────────────────┐         ┌──────────────────┐
│   DC1 (dc1)      │         │   DC2 (dc2)      │
│                  │         │                  │
│ ┌──────────────┐ │         │ ┌──────────────┐ │
│ │ Public Web   │ │         │ │ Public Web   │ │
│ │ Nginx/Angie  │ │         │ │ Nginx/Angie  │ │
│ │ APP_SCOPE=   │ │         │ │ APP_SCOPE=   │ │
│ │   public     │ │         │ │   public     │ │
│ └──────┬───────┘ │         │ └──────┬───────┘ │
│        │         │         │        │         │
│ ┌──────▼───────┐ │         │ ┌──────▼───────┐ │
│ │ PHP-FPM      │ │         │ │ PHP-FPM      │ │
│ │ Public       │ │         │ │ Public       │ │
│ └──────┬───────┘ │         │ └──────┬───────┘ │
│        │         │         │        │         │
│ ┌──────▼───────┐ │         │ ┌──────▼───────┐ │
│ │ Admin Web    │ │         │ │ Admin Web    │ │
│ │ platform.*   │ │         │ │ platform.*   │ │
│ │ APP_SCOPE=   │ │         │ │ APP_SCOPE=   │ │
│ │   private    │ │         │ │   private    │ │
│ └──────┬───────┘ │         │ └──────┬───────┘ │
│        │         │         │        │         │
│ ┌──────▼───────┐ │         │ ┌──────▼───────┐ │
│ │ PHP-FPM      │ │         │ │ PHP-FPM      │ │
│ │ Private      │ │         │ │ Private      │ │
│ └──────┬───────┘ │         │ └──────┬───────┘ │
│        │         │         │        │         │
│ ┌──────▼───────┐ │         │ ┌──────▼───────┐ │
│ │ Queue Worker │ │         │ │ Queue Worker │ │
│ │ APP_SCOPE=   │ │         │ │ APP_SCOPE=   │ │
│ │   full       │ │         │ │   full       │ │
│ └──────┬───────┘ │         │ └──────┬───────┘ │
└────────┼─────────┘         └────────┼─────────┘
         │                           │
         │                           │
         └───────────┬───────────────┘
                     │
        ┌────────────┼────────────┐
        │            │            │
        ▼            ▼            ▼
┌──────────┐  ┌──────────┐  ┌──────────┐
│PostgreSQL│  │  Redis   │  │OpenSearch│
│  Master  │  │Sentinel/ │  │ Cluster  │
│  + Repl  │  │ Cluster  │  │ (3 nodes)│
└──────────┘  └──────────┘  └──────────┘
     │            │            │
     │            │            │
     ▼            ▼            ▼
┌─────────────────────────────────────┐
│      Shared Storage (backups)       │
│  - DB backups (daily + WAL every 5m)│
│  - OpenSearch snapshots (daily)     │
└─────────────────────────────────────┘

Особенности:
- Каждый DC содержит полный набор сервисов (актив-актив)
- Очереди маршрутизируются по DC (dc, dc_executor колонки)
- При падении DC1, трафик и джобы перераспределяются на DC2
- Redis Sentinel обеспечивает failover для кэша
- PostgreSQL репликация для высокой доступности БД
- OpenSearch кластер с репликацией индексов
```

### Веб-слой
- **Балансировка**: внешний L7 балансировщик/Nginx с пулами по DC и health‑check’ами (`/healthz`). Sticky не требуется для публичной части; для админки — по сессии.
- **TLS**: терминация на балансировщике, внутренний трафик — mTLS по политике окружения.
- **Статика**: CDN/edge caching для `public/` ассетов, fallback к локальному Nginx.

### Очереди и фоновые задания
- **Драйвер**: кастомная очередь БД (`database`) с колонками `dc`/`dc_executor`.
- **Маршрутизация**: публикация джобов с учётом `DC_NAME`; режим «первый свободный воркер» при меж‑DC доставке.
- **Идемпотентность**: бизнес‑джобы должны иметь детерминированные ключи идемпотентности; повторные попытки с экспоненциальной задержкой, `failed` — мониторятся пакетом `monitor`.
- **Failover**: при падении одного DC воркеры другого DC подхватывают задания соответствующей очереди (по политике маршрутизации).

### Кэш/сессии
- **Основной**: Redis (при необходимости Sentinel) — `CACHE_STORE=redis`, `SESSION_DRIVER=redis|file|database`.
- **Fallback**: `RedisFallbackServiceProvider` автоматически переключает `cache/session/queue` на резервные драйверы при недоступности Redis.
- **Сроки жизни**: `SESSION_LIFETIME`, TTL кэшей — по доменной логике; очищение — через `php artisan optimize:clear` и инвалидации.

### Поиск (OpenSearch)
- **Кластер**: минимум 3 ноды в проде (1 мастер‑eligible + 2 data), для dev — single‑node.
- **Репликация**: `number_of_replicas >= 1` для индексов с пользовательскими данными; ILM/ретеншн для логов.
- **Реиндексация**: атомарная через алиасы; джобы индексации — идемпотентны и перезапускаемы.

### База данных
- **Режим**: PostgreSQL с синхронной/полусинхронной репликацией на резервный узел (по политике эксплуатации).
- **Бэкапы**: инкрементальные + ежедневные полные; хранение вне кластера с ретеншном ≥ 30 дней; регулярные тесты восстановления.
- **Zero‑downtime миграции**: по чек‑листу (добавление столбцов с default null, бэк‑филлы через джобы, переключение флагов).

### Логи и аудит
- **Каналы**: stack `stderr,opensearch`; fallback на файл при недоступности OpenSearch.
- **SOC/UDP**: при `AUDIT_LOG_CHANNEL=audit` — отправка в SIEM через UDP‑сислог с буферизацией.

### Админ‑панель (Orchid)
- **Доступность**: развёртывание в каждом DC; аутентификация через Keycloak/LDAP.
- **Сеансы**: хранение в Redis; fallback активируется автоматически.

### Здоровье и деградация
- **Health‑checks**: эндпоинт `/healthz` агрегирует БД, Redis, OpenSearch, очередь (легковесные проверки).
- **Graceful degradation**: отключение не‑критичных функций (поиск, предпросмотр) при частичных отказах; публичный контент — из кэша/БД.

### Процедуры аварий и тестирование
- **Failover**:
  1) Автоматический — по health‑check балансировщика и Sentinel.
  2) Ручной — переключение роутинга трафика на целевой DC, перезапуск воркеров `queue:restart`, проверка бэкграунд‑процессов в `monitor`.
- **Восстановление**:
  - БД — восстановление из последнего снапшота + WAL; проверка целостности.
  - Индексы — `reindex` джобами из очереди; без потери данных (RPO ≤ 5 мин).
- **Chaos/DR‑тесты**: плановые (ежеквартальные) имитации отказа одного DC и недоступности Redis/OpenSearch.

### Диаграмма сценария Failover

**Сценарий: падение DC1**

```
НОРМАЛЬНАЯ РАБОТА:
┌─────────────────────────────────────────┐
│      🌐 Load Balancer                   │
│  ┌──────────┐      ┌──────────┐        │
│  │  DC1     │      │  DC2     │        │
│  │  (UP)    │◄────►│  (UP)    │        │
│  └──────────┘      └──────────┘        │
└─────────────────────────────────────────┘
           │              │
           │              │
    ┌──────┴──────┐ ┌─────┴──────┐
    │ PostgreSQL  │ │ PostgreSQL │
    │ Redis       │ │ Redis      │
    │ OpenSearch  │ │ OpenSearch │
    └─────────────┘ └────────────┘

ОТКАЗ DC1 (детектирован через /healthz):
┌─────────────────────────────────────────┐
│      🌐 Load Balancer                   │
│  ┌──────────┐      ┌──────────┐        │
│  │  DC1     │      │  DC2     │        │
│  │  (DOWN)  │      │  (UP)    │◄───────┘
│  └──────────┘      └──────────┘        │
│     ❌ FAIL           ✅ ACTIVE         │
└─────────────────────────────────────────┘
           │              │
           │              │
    ┌──────┴──────┐ ┌─────┴──────┐
    │ ❌ OFFLINE  │ │ ✅ ACTIVE  │
    │             │ │ - Все      │
    │             │ │   запросы  │
    │             │ │ - Джобы    │
    │             │ │   из       │
    │             │ │   очереди  │
    └─────────────┘ └────────────┘

АВТОМАТИЧЕСКИЕ ДЕЙСТВИЯ:
1. Load Balancer обнаруживает DC1 DOWN через /healthz
2. Весь трафик переключается на DC2
3. Queue Workers в DC2 забирают задачи из очереди (dc=dc1)
4. Redis Fallback активируется при необходимости
5. OpenSearch продолжает работать (кластер из 3 нод)

ВОССТАНОВЛЕНИЕ DC1:
┌─────────────────────────────────────────┐
│      🌐 Load Balancer                   │
│  ┌──────────┐      ┌──────────┐        │
│  │  DC1     │      │  DC2     │        │
│  │  (UP)    │◄────►│  (UP)    │        │
│  └──────────┘      └──────────┘        │
│  ✅ RECOVERED      ✅ ACTIVE            │
└─────────────────────────────────────────┘
           │              │
           │              │
    ┌──────┴──────┐ ┌─────┴──────┐
    │ ✅ SYNC     │ │ ✅ ACTIVE  │
    │ - Синхронизация БД репликой│
    │ - Восстановление кэша      │
    │ - Реиндексация OpenSearch  │
    └─────────────┘ └────────────┘

РУЧНЫЕ ДЕЙСТВИЯ (при необходимости):
- php artisan queue:restart (в DC1)
- php artisan optimize:clear
- Проверка метрик в monitor пакете
- Валидация данных из бэкапов
```

### Матрица отказов
- Падение Redis: автоматический fallback, потеря части кеш‑хитов, сессии переводятся на резервный драйвер.
- Падение OpenSearch: поиск и логирование деградируют, основной функционал сайта — без простоев.
- Падение одного DC: трафик и джобы перераспределяются в оставшийся DC; RTO ≤ 15 минут.
- Падение БД: переход на реплику/восстановление; публичный кэшированный контент отдаётся в пределах TTL.

### Операционные регламенты
- Регулярность бэкапов: БД — ежедневно (полный) + каждые 5 минут WAL; OpenSearch снапшоты — ежедневно.
- Мониторинг: ключевые метрики (очереди, БД, Redis, OpenSearch, ошибки 5xx) с алертами в Grafana.
- Документация: хранить runbook’и фейловера и чек‑листы миграций рядом с этим файлом.
