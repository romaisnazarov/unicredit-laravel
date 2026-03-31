# ==============================================
# БАЗОВЫЕ НАСТРОЙКИ ПРИЛОЖЕНИЯ
# ==============================================

# Название приложения (используется в письмах, логах и интерфейсе)
APP_NAME=unicredit

# Окружение работы приложения (local/development/staging/production)
# Влияет на уровень логирования и отображение ошибок
APP_ENV=local

# Ключ шифрования приложения (32 символа)
# Генерируется командой: php artisan key:generate
# Без этого ключа не будут работать сессии и CSRF-защита
APP_KEY=

# Режим отладки (true - показывать детальные ошибки, false - скрывать)
# На продакшене должно быть false!
APP_DEBUG=true

# Часовой пояс сервера (например Europe/Moscow, UTC)
APP_TIMEZONE=Europe/Moscow


# ==============================================
# НАСТРОЙКИ ДОМЕНОВ И URL
# ==============================================

# Базовый URL публичной части приложения
APP_URL=http://localhost

#Домен для административной части приложения, проверяется только в приложении #через middleware CheckAdminDomainMiddleware, также все роуты админ панели #привязываются к указанному домену
#можно перечислить домены через запятую, если домена нет в списке, то появится #ошибка 403
PLATFORM_ADMIN_DOMAIN=pws-admin.localhost

#Порт для административной части приложения, проверяется только в приложении #через middleware CheckAdminDomainMiddleware
#(если порт не используется, то нужно отключить мидлвеер)
PLATFORM_ADMIN_PORT=8443


# ==============================================
# НАСТРОЙКИ КОНТЕЙНЕРОВ И КЛАСТЕРИЗАЦИИ
# ==============================================

#Используется для определения типа контейнера.
#Используемые значения public, private, full.
#Контейнер public использует
#APP_SCOPE=public,
#контейнер private APP_SCOPE=private,
#контейнеры queue_worker и cli APP_SCOPE=full
APP_SCOPE=public#private

#Указывается короткое название сервера, например dc1 (Data Center 1), а на втором #сервере dc2, пример в папке sync docker-compose.dc1.yml, docker-compose.dc2.yml
DC_NAME=dc1

#Для каждого сервера необходимо указать все обозначения серверов из DC_NAME, #чтобы каждый сервер знал о существовании других серверов
ALL_DC_NAMES=dc1,dc2


# ==============================================
# НАСТРОЙКИ РЕГИОНА И ЛОКАЛИЗАЦИИ
# ==============================================

# Основной язык интерфейса (ru, en и т.д.)
APP_LOCALE=ru

# Язык по умолчанию, если запрошенный не доступен
APP_FALLBACK_LOCALE=ru

# Локаль для генерации тестовых данных (faker)
APP_FAKER_LOCALE=ru_RUS

# ==============================================
# НАСТРОЙКИ ЛОГИРОВАНИЯ
# ==============================================
# Канал записи логов. Используемые значения "single", "daily", "slack", "syslog", "stderr", "errorlog", "monolog", "custom", "stack", "opensearch"
# Если нужно отправлять логи в stdout и ElasticSearch, то тут необходимо указать stack, и указать в LOG_STACK через запятую stderr,opensearch (для отпарвки данных в Elastic используем драйвер Opensearch)
LOG_CHANNEL=stack
LOG_LEVEL=debug
# Если LOG_CHANNEL=stack, то в LOG_STACK должны быть указаны каналы, через запятую
LOG_STACK=stderr,opensearch



# Отправка логов в ElasticSearch (используем драйвер opensearch)
# указать через запятую
LOG_ELASTIC_HOSTS=http://opensearch:9200
# название индекса сохранения
LOG_ELASTIC_INDEX_NAME=laravel-log
# разрешенные значения debug,info,notice,warning,error,critical,alert,emergency
LOG_ELASTIC_LOG_LEVEL=debug 

# ==============================================
# НАСТРОЙКИ БАЗЫ ДАННЫХ
# ==============================================

# Драйвер базы данных (pgsql)
DB_CONNECTION=pgsql

# Хост базы данных
DB_HOST=postgres

# Порт базы данных (5432 для PostgreSQL)
DB_PORT=5432

# Имя базы данных
DB_DATABASE=unicredit

# Пользователь и пароль для подключения к БД
DB_USERNAME=unicredit
DB_PASSWORD=unicredit


# ==============================================
# НАСТРОЙКИ КЭШИРОВАНИЯ И СЕССИЙ
# ==============================================

# Драйвер для кэширования (redis)
CACHE_DRIVER=redis

# Драйвер для хранения сессий (file, database, redis)
SESSION_DRIVER=file

# Время жизни сессии в минутах
SESSION_LIFETIME=120

# Шифровать ли данные сессии
SESSION_ENCRYPT=false

# Путь для cookie сессии
SESSION_PATH=/

# Домен для cookie сессии (null для текущего домена)
SESSION_DOMAIN=null

# Префикс для ключей кэша
CACHE_PREFIX=

#хранение сессий в CACHE_STORE
CACHE_STORE=redis

# ==============================================
# НАСТРОЙКИ ОЧЕРЕДЕЙ
# ==============================================

# Драйвер для обработки очередей (database)
QUEUE_CONNECTION=database


# ==============================================
# НАСТРОЙКИ ПОЧТЫ
# ==============================================

# Драйвер отправки почты (smtp, mailpit, log)
MAIL_MAILER=smtp

# SMTP сервер для отправки почты
MAIL_HOST=mailpit

# Порт SMTP сервера
MAIL_PORT=1025

# Логин и пароль для SMTP (если требуется)
MAIL_USERNAME=null
MAIL_PASSWORD=null

# Тип шифрования (tls, ssl, null)
MAIL_ENCRYPTION=null

# Email и имя отправителя по умолчанию
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"


# ==============================================
# НАСТРОЙКИ LDAP
# ==============================================

# Кэшировать ли LDAP запросы
LDAP_CACHE=false

# Логировать LDAP запросы
LDAP_LOGGING=true

# Имя подключения LDAP
LDAP_CONNECTION=default

# Хост LDAP сервера
LDAP_HOST=172.18.0.1

# Учетные данные для подключения к LDAP
LDAP_USERNAME="cn=admin,dc=example,dc=org"
LDAP_PASSWORD=admin_pass

# Порт LDAP сервера
LDAP_PORT=389

# Базовый DN для поиска
LDAP_BASE_DN="dc=example,dc=org"

# Таймаут подключения в секундах
LDAP_TIMEOUT=5

# Использовать SSL/TLS
LDAP_SSL=false
LDAP_TLS=false

# Использовать SASL аутентификацию
LDAP_SASL=false

# Указать путь к сертификатам
LDAP_OPT_X_TLS_CACERTFILE=/etc/ssl/certs/unicredit_root.pem
LDAP_OPT_X_TLS_CERTFILE=/path/to/your/client.crt // если нужно
LDAP_OPT_X_TLS_KEYFILE=/path/to/your/client.key // если нужно

# LDAP фильтр для поиска пользователей (опционально)
# Оставьте пустым для использования objectClasses из модели
# Пример для Active Directory:
# LDAP_USER_FILTER="(&(objectCategory=Person)(!(userAccountControl:1.2.840.113556.1.4.803:=2)))"
# Этот фильтр ищет только активных пользователей (исключает отключенные учетные записи)
LDAP_USER_FILTER=

# Атрибуты для поиска пользователя по логину (через запятую)
# Пример: sAMAccountName,mail,userPrincipalName,cn
LDAP_USER_SEARCH_ATTRIBUTES=sAMAccountName,mail,userPrincipalName,cn

# Домен по умолчанию для email пользователей без атрибута mail
LDAP_DEFAULT_EMAIL_DOMAIN=@tmp.ru

# Поле LDAP, содержащее список групп пользователя (memberOf для Active Directory)
# Для Active Directory должно быть: memberOf
# Для OpenLDAP может быть: memberOf или другое поле
LDAP_ROLE_FIELD=memberOf

# Атрибуты LDAP для поиска пользователя по логину (через запятую)
# По умолчанию: sAMAccountName,mail,userPrincipalName,cn
# Для Active Directory рекомендуется: sAMAccountName,mail,userPrincipalName,cn
# Для OpenLDAP можно использовать: uid,mail,cn
LDAP_USER_SEARCH_ATTRIBUTES=sAMAccountName,mail,userPrincipalName,cn

# Домен по умолчанию для email пользователей без атрибута mail
# Используется как fallback при генерации email из sAMAccountName
# Пример: @imb.ru, @company.com
LDAP_DEFAULT_EMAIL_DOMAIN=@tmp.ru

# Поле LDAP, содержащее список групп пользователя
# Для Active Directory: memberOf (по умолчанию)
# Для OpenLDAP: memberOf или другое поле в зависимости от схемы
# Это поле используется для получения списка групп, к которым принадлежит пользователь
# Значения извлекаются в формате DN (например: cn=GroupName,ou=Groups,dc=example,dc=org)
# Из DN извлекается CN (имя группы) для сопоставления с ролями в системе
LDAP_ROLE_FIELD=memberOf

# ==============================================
# НАСТРОЙКИ KEYCLOAK
# ==============================================

# URL сервера Keycloak
KEYCLOAK_URL=http://your-keycloak-url

# Realm в Keycloak
KEYCLOAK_REALM=your-realm

# Области доступа (scopes)
KEYCLOAK_SCOPE=openid

# ID клиента в Keycloak
KEYCLOAK_CLIENT_ID=your-client-id


# ==============================================
# НАСТРОЙКИ OPENSEARCH
# ==============================================

# Адреса серверов OpenSearch
OS_HOSTS="http://open_search:9200"

# Логин и пароль для OpenSearch (если требуется)
OS_USERNAME=
OS_PASSWORD=

# Префикс для всех индексов (например uni_site_user_logs)
OS_INDEX_PREFIX=uni_site

# Настройки AWS Signature V4 (если используется)
OS_SIG_V4_PROVIDER=
OS_SIG_V4_REGION=
OS_SIG_V4_SERVICE=

# SSL сертификаты (если используются)
OS_SSL_CERT=
OS_SSL_CERT_PASSWORD=
OS_SSL_KEY=
OS_SSL_KEY_PASSWORD=
# CA bundle (корневой сертификат) - эквивалент --cacert в curl
# Например: "/usr/share/opensearch/certs/root-ca.pem"
OS_SSL_CA_BUNDLE=

# Дополнительные настройки SSL
OS_OPT_VERIFY_SSL=true

# Настройки повторных попыток и обнаружения узлов
OS_OPT_RETRIES=
OS_OPT_SNIFF_ON_START=
OS_OPT_PORT_HOST_HEADERS=

# Индекс для ошибок (если используется)
OS_ERROR_INDEX=


# ==============================================
# НАСТРОЙКИ ДЛЯ SOC СИСТЕМЫ
# ==============================================

# Отправка логов в SOC систему
# Значение audit отправляет данные в siem по протоколу udp, значение daily - отправляет данные в файл, пустое значение - выключено
AUDIT_LOG_CHANNEL=daily#или audit, или не указывать, тогда данные не будут отправляться
# хост
AUDIT_SYSLOG_HOST=127.0.0.1
# порт
AUDIT_SYSLOG_PORT=514
# любое название, будет вставляться между датой и данными формата ключ-значение
AUDIT_SYSLOG_NAME=xxxx #можно вписать любое название

# ==============================================
# ВНЕШНИЕ API
# ==============================================

# API для получения курсов валют
API_CURRENCY_RATES=http://app/test/currency/rates

# API для получения списка банкоматов
API_ATM=/atm

# API для получения списка отделений
API_BRANCH=/branch


# ==============================================
# СИСТЕМНЫЕ НАСТРОЙКИ
# ==============================================

# Пароль для защищенных API роутов (импорт данных и т.д.). Например, чтобы #обновить курсы валют, нужно дернуть ручку #public_domain#/api/v1/exchange-rates/mcsp?sync_password=_k1tnXBvGIuF6LZr
# данные запишутся в очередь
SYNC_PASSWORD=_k1tnXBvGIuF6LZr
