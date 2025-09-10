### Запуск
Скопировать .env
```bash
cp .env.example .env
```
Добавить токен Dadata в .env
```dotenv
DADATA_TOKEN=!changeMe!
```
Установить зависимости и собрать фронт
```bash
composer install
npm i
npm run build:ssr
```
Запустить контейнеры
```bash
docker compose up -d
```
Приложение будет доступно по адресу http://localhost:8000
