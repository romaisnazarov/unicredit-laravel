# Многостадийная сборка для Vue.js приложения

# Стадия 1: Сборка приложения
FROM node:20-alpine AS build

# Установка рабочей директории
WORKDIR /app

# Копирование файлов зависимостей
COPY package*.json ./

# Установка зависимостей
RUN npm ci

# Копирование исходного кода
COPY . .

# Сборка приложения для production
RUN npm run build

# Стадия 2: Production сервер
FROM nginx:alpine AS production

# Копирование собранных файлов из стадии сборки
COPY --from=build /app/dist /usr/share/nginx/html

# Копирование конфигурации nginx (опционально)
# COPY nginx.conf /etc/nginx/conf.d/default.conf

# Открытие порта
EXPOSE 80

# Запуск nginx
CMD ["nginx", "-g", "daemon off;"]

# Стадия 3: Development (для разработки)
FROM node:20-alpine AS development

WORKDIR /app

# Копирование файлов зависимостей
COPY package*.json ./

# Установка зависимостей
RUN npm ci

# Копирование исходного кода
COPY . .

# Открытие порта для dev сервера
EXPOSE 5173

# Запуск dev сервера
CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]

