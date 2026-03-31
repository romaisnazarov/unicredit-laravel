#!/usr/bin/env bash
set -euo pipefail

HASH_FILE="./ci/last_config_hash"
WATCHED_DIRS=("docker-dev" ".env")

echo "🔍 Проверка изменений конфигурации контейнеров..."

# Получить новый хеш по всем файлам внутри WATCHED_DIRS
NEW_HASH=$(find "${WATCHED_DIRS[@]}" -type f -print0 | sort -z | xargs -0 cat | sha256sum | awk '{print $1}')

# Старый хеш (если есть)
OLD_HASH=""
if [[ -f "$HASH_FILE" ]]; then
  OLD_HASH=$(cat "$HASH_FILE")
fi

# Сравнение и пересборка
if [[ "$NEW_HASH" != "$OLD_HASH" ]]; then
  echo "🔄 Конфигурация изменилась. Пересобираем контейнеры и перезапускаем кластер..."
  make cluster-dev-build
  make cluster-dev-down
  make cluster-dev-up cluster-dev-up ARGS=--force-recreate
  echo "$NEW_HASH" > "$HASH_FILE"
  echo "✅ Пересборка завершена"
else
  echo "✅ Конфигурация не изменилась. Пересборка не требуется."
fi
