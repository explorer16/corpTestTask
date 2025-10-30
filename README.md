<h2>Установка</h2>

Клонируем репозиторий
```bash
git clone https://github.com/explorer16/corpTestTask.git
```

Переходим в директорию проекта
```bash
cd corpTestTask
```

Поднимаем контейнеры
```bash
docker compose up -d --build
```

Устанавливаем зависимости Laravel
```bash 
docker exec corp_app composer install
```

Копируем файл окружения
```bash
docker exec corp_app cp .env.example .env
```

Генерируем ключ приложения
```bash
docker exec corp_app php artisan key:generate
```

Генерируем ключ приложения
```bash
docker exec corp_app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
```

Далее вставляем в .env файл сообщение в ENDPOINT_MESSAGE

После этого через ngrok (или другое решение) получаем глобальный url.
Ставим этот url в APP_URL в .env

Прописываем команду для получения первой части кода
```bash
docker exec corp_app php artisan app:get_first_code
```

После этого первая часть будет записана в кэш, а также на /endpoint придёт второй код,
который тоже будет записан в кэш

После первой команды через несколько секунд прописываем вторую команду
```bash
docker exec corp_app php artisan app:send_full_code
```

Если второй части нет, то будет выведено соответствующее сообщение, а если есть, то будет получено сообщение из .env
