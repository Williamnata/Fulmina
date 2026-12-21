# Fulmina

Site em Laravel 13. Requer PHP 8.3+, Composer e Node.js/npm para compilar os assets.

## Desenvolvimento local

```sh
composer install
copy .env.example .env # no Windows; use cp no macOS/Linux
php artisan key:generate
npm install
npm run build
php artisan migrate
php artisan serve
```

Abra `http://localhost:8000`. Para usar MySQL local, configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` no `.env` antes de migrar.

## Deploy na Railway

1. Envie este repositório para GitHub e crie um projeto Railway usando esse repositório como serviço web. A Railway detecta o PHP/Laravel e usa o `railway.json` para iniciar o serviço.
2. Adicione um serviço MySQL ao mesmo projeto Railway.
3. No serviço web, configure estas variáveis:

   ```env
   APP_NAME=Fulmina
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=<saída de php artisan key:generate --show>
   APP_URL=https://seu-dominio
   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

   Troque `MySQL` pelo nome do serviço de banco se ele tiver outro nome. Gere `APP_KEY` localmente com `php artisan key:generate --show` e cadastre o valor como variável Railway; não use aspas nem publique o valor no repositório.
4. Gere um domínio em **Settings → Networking** ou conecte seu domínio próprio. Ajuste `APP_URL` para a URL HTTPS final.
5. Faça o deploy. O comando em `railway.json` executa `php artisan migrate --force` antes de iniciar o servidor HTTP na porta `$PORT` da Railway.
6. Crie o administrador uma vez, pelo terminal do serviço web em **Railway → serviço → Deployments → View logs / shell** (ou usando `railway run` com o serviço vinculado):

   ```sh
   php artisan admin:criar voce@email.com
   ```

   O painel fica em `/admin`.

O `SESSION_DRIVER=file` e o `CACHE_STORE=file` são adequados para uma instância simples. Como o disco do serviço pode ser efêmero, não guarde uploads persistentes no disco local; use um volume ou armazenamento de objetos se o site passar a receber arquivos.
