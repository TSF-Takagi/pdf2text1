FROM php:8.1-cli

# 必要なパッケージのインストール
RUN apt-get update && apt-get install -y \
    libpoppler-cpp-dev \
    libpoppler-glib-dev \
    poppler-utils \
    ghostscript \
    imagemagick \
    libmagickwand-dev \
    python3-dev \
    python3-pip \
    git \
    unzip \
    wget \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    && rm -rf /var/lib/apt/lists/*

# Pythonライブラリのインストール（サンプルPDF作成用）
RUN pip3 install --break-system-packages reportlab

# PHP拡張機能のインストール
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
    fileinfo \
    gd \
    && pecl install imagick \
    && docker-php-ext-enable imagick

# Composerのインストール
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 作業ディレクトリの設定
WORKDIR /app

# 必要なディレクトリの作成
RUN mkdir -p /app/input /app/output /app/logs /app/src

# ディレクトリの権限設定
RUN chmod 755 /app/input /app/output /app/logs /app/src

# composerファイルをコピー（後で作成予定）
COPY composer.json composer.lock* ./

# Composer依存関係のインストール
RUN composer install --no-dev --optimize-autoloader

# アプリケーションファイルのコピー
COPY . .

# 実行権限の設定
RUN chmod +x src/*.php

CMD ["php", "src/main.php"]
