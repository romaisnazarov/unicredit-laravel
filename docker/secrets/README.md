Примеры и инструкция по созданию Docker secrets для OpenSearch и Grafana

1) Создайте директорию `docker/secrets` (в корне проекта `docker/secrets`).

2) Файлы примеров:
   - `opensearch_admin_password.txt` — содержит пароль администратора OpenSearch
   - `grafana_admin_user.txt` — содержит имя админа Grafana
   - `grafana_admin_password.txt` — содержит пароль админа Grafana

3) Для создания секретов локально используйте:
   ```
   docker secret create opensearch_admin_password docker/secrets/opensearch_admin_password.txt
   docker secret create grafana_admin_user docker/secrets/grafana_admin_user.txt
   docker secret create grafana_admin_password docker/secrets/grafana_admin_password.txt
   ```

4) Для разработки (docker-compose) достаточно создать файлы в `docker/secrets` и при запуске Docker Compose (в режиме swarm) указать их; для простой локальной разработки без swarm можно монтировать эти файлы внутрь контейнера или использовать переменные окружения через `env_file` (но не храните пароли в git).

5) После добавления секретов: проверьте, что OpenSearch security включён и Dashboards/Grafana могут аутентифицироваться через эти креденшалы.


