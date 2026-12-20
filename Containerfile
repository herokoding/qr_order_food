# --- PHP 7.4 fpm image ---
FROM php:7.4-fpm AS php
RUN docker-php-ext-install mysqli
# Timpa seluruh www.conf: sertakan listen/user/group (bukan hanya pm.*)
# supaya FPM bisa dijangkau nginx dari container lain.
RUN printf '%s\n' \
    '[www]' \
    'user = www-data' \
    'group = www-data' \
    'listen = 9000' \
    'clear_env = no' \
    'catch_workers_output = yes' \
    'pm = dynamic' \
    'pm.max_children = 30' \
    'pm.start_servers = 5' \
    'pm.min_spare_servers = 3' \
    'pm.max_spare_servers = 10' \
    'php_admin_value[date.timezone] = Asia/Jakarta' \
    > /usr/local/etc/php-fpm.d/www.conf

# --- Nginx image ---
FROM nginx:1.21-alpine AS nginx
RUN printf '%s\n' \
    'server {' \
    '    listen 80;' \
    '    server_name localhost;' \
    '    root /var/www/html;' \
    '    index index.php index.html index.htm;' \
    '    location / {' \
    '        try_files $uri $uri/ /index.php?$query_string;' \
    '    }' \
    '    location ~ \.php$ {' \
    '        include fastcgi_params;' \
    '        fastcgi_pass php:9000;' \
    '        fastcgi_index index.php;' \
    '        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;' \
    '        fastcgi_param PATH_INFO $fastcgi_path_info;' \
    '        fastcgi_split_path_info ^(.+\.php)(/.+)$;' \
    '        fastcgi_buffers 16 16k;' \
    '        fastcgi_buffer_size 32k;' \
    '        fastcgi_read_timeout 300s;' \
    '        fastcgi_send_timeout 300s;' \
    '    }' \
    '    location ~ /\.ht {' \
    '        deny all;' \
    '    }' \
    '}' \
    > /etc/nginx/conf.d/default.conf
