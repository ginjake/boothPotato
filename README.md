# これはなに

boothの欲しいモノを管理するページです

[サンプル](https://www.ginjake.net/home?id=125591316)

## ローカル開発

PHP 8.4、Laravel 13、Node.js 24、MySQL 8.4 を Docker Compose で起動します。
初回は `src/.env.example` を `src/.env` にコピーし、`DB_PASSWORD` にランダムなパスワードを設定してください。
既存の `.env` は上書きせず、DB_HOST=mysql、DB_USERNAME=user、DB_DATABASE=potato を確認してください。
Twitter ログインには `TWITTER_CLIENT_ID`、`TWITTER_CLIENT_SECRET`、`TWITTER_CALLBACKURL` を設定します。

```sh
docker compose --env-file src/.env up -d --build
docker compose --env-file src/.env exec app composer install
# APP_KEY が空の新規環境だけで実行
docker compose --env-file src/.env exec app php artisan key:generate
docker compose --env-file src/.env exec app npm ci
docker compose --env-file src/.env exec app npm run build
docker compose --env-file src/.env exec app php artisan migrate
docker compose --env-file src/.env exec app vendor/bin/phpunit
```

ブラウザで http://localhost/ を開きます。phpMyAdmin が必要な場合だけ
`docker compose --env-file src/.env --profile admin up -d phpmyadmin` で起動し、
http://127.0.0.1:8081/ からアプリ用のDBユーザーでログインします。

## 旧環境からの移行

- MySQL 5.7 の `mysql-data` は保持し、8.4 は別の `mysql84-data` を使います。
  既存データが必要なら、旧環境でアプリDBの論理バックアップを取得し、新しい空のDBに復元してから
  `php artisan migrate` を実行してください。移行確認まで旧ボリュームを削除しないでください。
- 過去の `src/.env.local` に含まれる `APP_KEY` は再利用しないでください。
  同じ鍵を使っている環境では暗号化済みデータの有無を確認し、必要な再暗号化とセッション失効を計画して鍵を交換してください。
- 本番は HTTPS を使用し、`APP_ENV=production`、`APP_DEBUG=false`、`SESSION_SECURE_COOKIE=true` を設定してください。
  Web サーバーの公開先は `src/public` です。

# ライセンス
アプリケーション本体はMIT Licenseです。  
使用ライブラリについては各ライブラリのライセンスに従ってください


# 作者
[ginjake](https://twitter.com/sirojake)
