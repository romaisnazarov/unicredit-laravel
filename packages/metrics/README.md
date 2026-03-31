# Metrics Module
## Актуальная информация от (08.10.25)

Модуль `metrics` предназначен для сбора, экспонирования и визуализации метрик Laravel-приложения в формате Prometheus.  
Метрики собираются в момент выполнения джобов, работы воркеров и из системных команд, а затем отдаются через HTTP АПИ `/internal-metrics`.

## Основные изменения
### 1. Новый модуль `metrics`
* Введён отдельный модуль для сбора метрик и интеграции с Prometheus. 
* Включает команды и сервис-провайдеры для отслеживания джобов и воркеров.
### 2. Настроена сборка под (docker-dev)
* Инструкцию см. в пункте [Сборка под docker-dev](#сборка-под-docker-dev-алгоритм-действий)
* Изменения для сборки (docker-dev)
    * Добавлен [basic_auth](../../docker-dev/angie/htpasswd/.htpasswd) с доступом к списку метрик
    * Добавлен [location](../../docker-dev/angie/templates) в конфиги angie
    * Доработан [docker-compose.yml](../../docker-dev/docker-compose.yml)
    * Добавлена конфигурация для [grafana](../../docker-dev/grafana)
    * Добавлена конфигурация для [prometheus](../../docker-dev/prometheus)
    * Queue workers запускаются напрямую через docker-compose command (без supervisor)
    * Scheduler запускается через отдельный контейнер `scheduler-dc1` (без supervisor)
    * Supervisor используется только в PHP-FPM контейнере для запуска `metrics:php-stats`
### 3. Настроена сборка под (docker-local)
* Обновил инициализацию сервиса под работу с Sentinel, управление через [ENV переменные]

## Схема взаимодействия
![process_metrics.png](docs/process_metrics.png)

## План действий для настройки метрик

### Для docker-dev окружения:
* Queue workers запускаются через docker-compose с командой `queue:work:with-metrics` (без supervisor)
* Контейнер `scheduler-dc1` запускает Laravel Scheduler, который выполняет `metrics:queue-backlog` каждую минуту
* Supervisor в PHP-FPM контейнерах запускает `metrics:php-stats` каждую минуту

### Для Kubernetes окружения:
* Queue workers запускаются через Kubernetes Deployment с командой `queue:work:with-metrics`
* Для `metrics:queue-backlog` - использовать отдельный Deployment для Laravel Scheduler ИЛИ Kubernetes CronJob
* Для `metrics:php-stats` - использовать Kubernetes CronJob (каждую минуту)
* Supervisor НЕ используется в Kubernetes - все управляется через Kubernetes ресурсы

## Структура модуля
```text
metrics/
├── README.md                   # Документация
├── composer.json               # Определение пакета
└── src
    ├── Commands                 # Консольные команды
    │   ├── Metrics
    │   │   ├── MetricsQueueBacklogCommand.php   # Сбор размера задач в очереди (метрика: **pending_total**)
    │   │   └── MetricsWorkerMemoryCommand.php   # (доп. команда) Мониторинг памяти и uptime воркеров (метрика: **uptime_seconds**, **memory_usage_bytes**)
        │   └── MetricsPhpStatsCommand.php       # 
        │   └── MetricsWorkerCommand.php         # Запуск воркера с отслеживанием метрик (**active_total**, **memory_usage_bytes**, **cpu_percent**, **uptime_seconds**), обертка над artisan queue:work
    │   └── Simulate
    │       └── MetricsSimulateCommand.php       # Генерация тестовых процессов
    │
    ├── Enum                     # Перечисления (enum) для метрик
    │   ├── JobMetricEnum.php                     # Метрики, связанные с задачами (jobs)
    │   └── WorkerMetricEnum.php                  # Метрики, связанные с воркерами
    │
    ├── Facades                  # Фасады
    │   └── Metrics.php                            # Упрощённый доступ к MetricsCollector
    │
    ├── Factories                # Фабрики
    │   └── MetricsAdapterFactory.php             # Создание адаптеров для работы с метриками
    │
    ├── Http
    │   └── Controllers
    │       └── MetricsController.php             # АПИ метод для экспорта метрик в Prometheus
    │
    ├── Jobs
    │   └── Simulate
    │       └── MetricsSimulateJob.php            # Тестовый job для симуляции процесса
    │
    ├── Providers
    │   ├── MetricsServiceProvider.php            # Регистрация сервисов, команд. Регситрация события для метрик job (processed\failed) (метрика: **processed_success_total**, **processed_failed_total**)
    │   └── RouteMetricsServiceProvider.php       # Регистрация роутов для метрик
    │
    └── Services
        ├── MetricsCollector.php                   # Сервис с функциями для сохранения метрик
        └── MetricsCollectorInterface.php          # Контракт для сборщика метрик
```

## Список метрик
| Метрика                             | Тип       | Где собирается               | Описание                                                   | Лейблы                                      |
| ----------------------------------- | --------- | ---------------------------- | ---------------------------------------------------------- | ------------------------------------------- |
| `job_duration_seconds`              | Histogram | `MetricsServiceProvider`     | Время выполнения каждой job                                | `dc`, `container`, `job`, `queue`, `status` |
| `job_processed_success_total`       | Counter   | `MetricsServiceProvider`     | Количество успешно выполненных задач                       | `dc`, `container`, `job`, `queue`           |
| `job_processed_failed_total`        | Counter   | `MetricsServiceProvider`     | Количество упавших задач                                   | `dc`, `container`, `job`, `queue`           |
| `job_pending_total`                 | Gauge     | `MetricsQueueBacklogCommand` | Количество задач в очереди                                 | `dc`, `container`, `queue`                  |
| `worker_uptime_seconds`             | Gauge     | `MetricsWorkerMemoryCommand` | Время работы воркера                                       | `dc`, `container`, `worker`                 |
| `worker_memory_usage_bytes`         | Gauge     | `MetricsWorkerMemoryCommand` | Используемая память воркера                                | `dc`, `container`, `worker`                 |
| `worker_cpu_percent`                | Gauge     | `MetricsWorkerMemoryCommand` | Используемый CPU воркером (в %)                            | `dc`, `container`, `worker`                 |
| `php_info`                          | Gauge     | Автоматически (PHP runtime)  | Информация о PHP окружении                                 | `version`                                   |
| `php_runtime_memory_bytes`          | Gauge     | `MetricsPhpStatsCommand`     | Текущий объем занятой памяти PHP процесса                  | `dc`, `container`                           |
| `php_runtime_memory_peak_bytes`     | Gauge     | `MetricsPhpStatsCommand`     | Пиковый объем занятой памяти PHP процесса                  | `dc`, `container`                           |
| `php_runtime_gc_runs`               | Gauge     | `MetricsPhpStatsCommand`     | Количество запусков сборщика мусора                        | `dc`, `container`                           |
| `php_runtime_gc_collected`          | Gauge     | `MetricsPhpStatsCommand`     | Количество собранных циклических объектов                  | `dc`, `container`                           |
| `php_runtime_gc_roots`              | Gauge     | `MetricsPhpStatsCommand`     | Количество корневых объектов в памяти                      | `dc`, `container`                           |
| `php_runtime_memory_leak_suspected` | Gauge     | `MetricsPhpStatsCommand`     | Флаг подозрения на утечку памяти (1 = подозрение, 0 = нет) | `dc`, `container`                           |
---

## Тестирование функционала
### (сборка под docker) Алгоритм действий для локального тестирования, с помощью симуляции процессов
1. Собрать образ `make build`
2. Поднять контейнеры `make up`
    * **Ожидаемый результат:**
      * Поднялись имеющиеся контейнеры + новые (grafana, prometheus)
      * Контейнер angine поднят
      * Контейнер queue_worker поднят
3. Выполнить команду `make cli`
    * Установить зависимости `composer install`
    * Выполнить внутри контейнера команду `php artisan metrics:simulate-all`
       * **Ожидаемый результат:**
         * Создаем 5 джоб с упсшеными результатом выполнения
         * Создаем 2 джобы с ошибкой
         * Формируются метрики для джоб событий (processed_success_total, processed_failed_total)
         * При обработке джоб воркерами, формируется событие для отслеживания длительности обработки джобы (duration_seconds)
4. Для проверки кейса, когда воркеры остановились, необходимо
   * Выполнить команду `docker stop <queue_worker>`
   * **Ожидаемый результат:**
     * Воркеры остановятся
     * Метрика обновится, так как настроен Laravel Scheduler для вызова artisan команд (пункт 5)
5. Laravel Scheduler вызов команды каждую минуту
   * Вызывается через контейнер `scheduler-dc1`, который запускает `php artisan schedule:run` каждую минуту
   * Выполняет команду `artisan metrics:queue-backlog` - формирует метрику по количеству задач в очереди (pending_total)
6. Вызов команды по расписанию, через supervisor в PHP-FPM контейнере
    * Вызывается [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) каждую минуту через supervisor
        * artisan metrics:php-stats - формирует метрику по php-fpm процессам
7. Повторить пункт (3)
   * * **Ожидаемый результат:**
     * Процесс создаст джобы
     * Обновить метрика (pending_total), так как на фоне будет запущена команда (artisan metrics:queue-backlog) по расписанию, джобы будут ждать свободного воркера, но мы отключили их. 
8. Включить воркер обратно
    * Выполнить команду `docker restart <queue_worker>`
9. Вызвать АПИ запрос `<host>:8443/internal-metrics`
   * Указать логин\пароль от basic_auth
   * **Ожидаемый результат**
     * Список собранных метрик для работы с Prometheus
___
### (сборка под docker-dev) Алгоритм действий
1. Собрать образ `make cluster-dev-build`
2. Поднять контейнеры `make cluster-dev-up`
    * **Ожидаемый результат:**
        * Поднялись имеющиеся контейнеры + новые (grafana, prometheus)
3. Выполнить команду `make deploy-dev` 
   * **Ожидаемый результат:**
        * Все зависимости установились
        * Воркеры запустились и собирают метрику, так как в [docker-compose.yml](../../docker-dev/docker-compose.yml) настроен запуск команды `php artisan queue:work:with-metrics`
4. Перейти в контейнер, выполнить команду `docker exec -it private-dc1 bash`
5. Выполнить внутри контейнера команду `php artisan metrics:simulate-all`
    * **Ожидаемый результат:**
        * Создаем 5 джоб с упсшеными результатом выполнения
        * Создаем 2 джобы с ошибкой
        * Формируются метрики для джоб событий (processed_success_total, processed_failed_total)
        * При обработке джоб воркерами, формируется событие для отслеживания длительности обработки джобы (duration_seconds)
6. Вызов команды по расписанию, через Laravel Scheduler
    * Контейнер `scheduler-dc1` запускает `php artisan schedule:run` каждую минуту
    * Выполняет [MetricsQueueBacklogCommand.php](src/Commands/Metrics/MetricsQueueBacklogCommand.php) каждую минуту
        * artisan metrics:queue-backlog - формирует метрику по количеству задач в очереди (pending_total)
7. Вызов команды по расписанию, через supervisor в PHP-FPM контейнере
    * Supervisor в контейнере `public-dc1`/`private-dc1` запускает [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) каждую минуту
        * artisan metrics:php-stats - формирует метрику по php-fpm процессам
8. Вызвать АПИ запрос `<host>:8443/internal-metrics`
    * Указать логин\пароль от basic_auth
    * **Ожидаемый результат**
        * Список собранных метрик для работы с Prometheus
9. Перейти по адресу `<host>:3000/dashboards`
   * Указать логин\пароль от админки Grafana, указаны в ENV
   * Открыть дашборд (Unicredit Metrics (docker-dev))
   * 
___
## Prometheus / Grafana Dashboard Documentation

**Описание дашборда:**  
Дашборд предназначен для мониторинга состояния очередей Laravel, работы воркеров и обработки jobs.  
Содержит метрики успешности выполнения, времени выполнения, использования ресурсов и текущего backlog.

**Ссылка на дашборд (docker-dev):** 
* [jobs-workers-metrics.json](../../docker/grafana/provisioning/dashboards/jobs-workers-metrics.json)
* [php-processes-metrics.json](../../docker/grafana/provisioning/dashboards/php-processes-metrics.json)

### 1. Jobs Processed: Success vs Failed
- **Метрики:** `job_processed_success_total`, `job_processed_failed_total`
- **Описание:** Отображает количество успешно выполненных и проваленных jobs по каждой очереди.
- **Цель:** Позволяет быстро выявлять очереди с высоким уровнем ошибок и принимать меры по исправлению.
- **Как собирается:** В [MetricsServiceProvider.php](src/Providers/MetricsServiceProvider.php) через отслеживание событий (JobProcessed/JobFailed)

### 2. Job Duration (p95)
- **Метрика:** `job_duration_seconds` (гистограмма)
- **Описание:** Время выполнения jobs, визуализируется 95-й процентиль (`p95`).
- **Как собирается:** В [MetricsServiceProvider.php](src/Providers/MetricsServiceProvider.php) через отслеживание событий (JobProcessed/JobFailed)

### 3. Pending Jobs per Queue
- **Метрика:** `job_pending_total`
- **Описание:** Количество jobs, которые находятся в очереди и ещё не обработаны.
- **Цель:** Мониторинг backlog для предотвращения задержек в обработке задач и обеспечения своевременного выполнения jobs.
- **Как собирается:** В [MetricsQueueBacklogCommand.php](src/Commands/Metrics/MetricsQueueBacklogCommand.php) через artisan команду

### 4. Active Workers
- **Метрика:** `worker_active_total`
- **Описание:** Количество воркеров, которые в данный момент запущены и активно обрабатывают очередь.
- **Цель:** Позволяет мониторить, сколько воркеров активно работает, выявлять недогруженные или остановленные воркеры и контролировать масштабирование очередей.
- **Как собирается:** В [MetricsWorkerCommand.php](src/Commands/Metrics/MetricsWorkerCommand.php) через artisan команду

### 5. Worker Uptime
- **Метрика:** `worker_uptime_seconds`
- **Описание:** Время работы каждого воркера с момента запуска.
- **Цель:** Контроль стабильности работы воркеров и своевременное выявление перезапусков.
- **Как собирается:** В [MetricsWorkerCommand.php](src/Commands/Metrics/MetricsWorkerCommand.php) через artisan команду

### 6. Worker Memory Usage
- **Метрика:** `worker_memory_usage_bytes`
- **Описание:** Потребление оперативной памяти каждым воркером.
- **Цель:** Позволяет отслеживать утечки памяти, контролировать потребление ресурсов и оптимизировать работу контейнеров.
- **Как собирается:** В [MetricsWorkerCommand.php](src/Commands/Metrics/MetricsWorkerCommand.php) через artisan команду

### 7. Worker CPU Usage
- **Метрика:** `worker_cpu_percent`
- **Описание:** Загруженность CPU каждого воркера.
- **Цель:** Обнаружение перегруженных воркеров и балансировка нагрузки между ними.
- **Как собирается:** В [MetricsWorkerCommand.php](src/Commands/Metrics/MetricsWorkerCommand.php) через artisan команду

### 8. PHP Runtime Memory Usage
- **Метрика:** `php_runtime_memory_bytes`
- **Описание:** Текущий объем занятой памяти PHP процесса.
- **Цель:** Отслеживание потребления памяти отдельными PHP процессами для выявления утечек.
- **Как собирается:** В [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) через artisan команду

### 9. PHP Runtime Peak Memory
- **Метрика:** `php_runtime_memory_peak_bytes`
- **Описание:** Пиковый объем памяти, который занял PHP процесс.
- **Цель:** Мониторинг максимального потребления памяти процессами для планирования ресурсов.
- **Как собирается:** В [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) через artisan команду

### 10. PHP GC Runs
- **Метрика:** `php_runtime_gc_runs`
- **Описание:** Количество запусков сборщика мусора (GC) для PHP процесса.
- **Цель:** Позволяет отслеживать активность сборки мусора и выявлять аномалии.
- **Как собирается:** В [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) через artisan команду

### 11. PHP GC Collected
- **Метрика:** `php_runtime_gc_collected`
- **Описание:** Количество собранных циклических объектов.
- **Цель:** Помогает понимать эффективность работы сборщика мусора и выявлять потенциальные утечки.
- **Как собирается:** В [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) через artisan команду

### 12. PHP GC Roots
- **Метрика:** `php_runtime_gc_roots`
- **Описание:** Количество корневых объектов в памяти.
- **Цель:** Мониторинг структуры памяти для диагностики утечек.
- **Как собирается:** В [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) через artisan команду

### 13. PHP Memory Leak Suspected
- **Метрика:** `php_runtime_memory_leak_suspected`
- **Описание:** Флаг подозрения на утечку памяти (1 = подозрение, 0 = нет).
- **Цель:** Быстрое выявление процессов с потенциальными утечками памяти.
- **Как собирается:** В [MetricsPhpStatsCommand.php](src/Commands/Metrics/MetricsPhpStatsCommand.php) через artisan команду и Redis для сравнения с предыдущим значением памяти

## ENV переменные (docker-dev)
```
METRICS_DRIVER=redis - драйвер для хранения данных по метрикам
REDIS_METRICS_HOST - хост Redis
REDIS_METRICS_PORT - порт Redis
REDIS_METRICS_DB - слой для хранения данных
REDIS_METRICS_USERNAME - логин
REDIS_METRICS_PASSWORD - пароль

GF_SECURITY_ADMIN_USER - Имя пользователя от админки Grafana
GF_SECURITY_ADMIN_PASSWORD - Пароль пользователя от админки Grafana
```
## ENV переменные (docker-local)
```
# Metrics PROD
METRICS_DRIVER=redis - драйвер для хранения данных по метрикам
METRICS_REDIS_CLIENT=phpredis-sentinel - клиент
METRICS_REDIS_SENTINEL_HOST=sentinel-dc2 -  хост Redis
METRICS_REDIS_SENTINEL_PORT=26379 - порт Redis
METRICS_REDIS_SENTINEL_SERVICE=mymaster - название узла
METRICS_REDIS_DB=3

GF_SECURITY_ADMIN_USER - Имя пользователя от админки Grafana
GF_SECURITY_ADMIN_PASSWORD - Пароль пользователя от админки Grafana
```

## Настройка для Kubernetes окружения

Для продакшена в Kubernetes окружении:

### Запуск команд метрик

1. **`metrics:queue-backlog`** (каждую минуту):
   - Вариант A: Отдельный Deployment для Laravel Scheduler:
     ```yaml
     # Запускает: while :; do php artisan schedule:run; sleep 60; done
     ```
   - Вариант B: Kubernetes CronJob:
     ```yaml
     apiVersion: batch/v1
     kind: CronJob
     metadata:
       name: metrics-queue-backlog
     spec:
       schedule: "*/1 * * * *"
       jobTemplate:
         spec:
           template:
             spec:
               containers:
               - name: metrics
                 image: your-app-image
                 command: ["php", "artisan", "metrics:queue-backlog"]
               restartPolicy: OnFailure
     ```

2. **`metrics:php-stats`** (каждую минуту):
   - Kubernetes CronJob:
     ```yaml
     apiVersion: batch/v1
     kind: CronJob
     metadata:
       name: metrics-php-stats
     spec:
       schedule: "*/1 * * * *"
       jobTemplate:
         spec:
           template:
             spec:
               containers:
               - name: metrics
                 image: your-app-image
                 command: ["php", "artisan", "metrics:php-stats"]
               restartPolicy: OnFailure
     ```

3. **Queue workers с метриками**:
   - Запускаются через Kubernetes Deployment/StatefulSet с командой:
     ```yaml
     command: ["php", "artisan", "queue:work:with-metrics", "--queue=default"]
     ```

### Автоматические метрики (не требуют дополнительных контейнеров)

- `job_processed_success_total`, `job_processed_failed_total`, `job_duration_seconds` - собираются автоматически через события Laravel в queue worker pods
- `worker_active_total`, `worker_memory_usage_bytes`, `worker_cpu_percent`, `worker_uptime_seconds` - собираются автоматически, если используется `queue:work:with-metrics`
