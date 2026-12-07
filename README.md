# fiecfy API Back-end

API completa desenvolvida em **PHP 8+ / Laravel 11 / MySQL** simulando o Spotify

## Como rodar localmente

1. Copie o arquivo de ambiente:
   ```bash
   cp .env.example .env
   ```
2. Configure o banco **MySQL** (`DB_DATABASE=fiecfy`) e suas credenciais do **Mailtrap** no `.env`.
3. Instale as dependências e gere a chave:
   ```bash
   composer install
   php artisan key:generate
   ```
4. Crie o link simbólico do Storage para arquivos públicos:
   ```bash
   php artisan storage:link
   ```
5. Rode as migrations e os seeders (popula o banco com usuário e faixas da Deezer)
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Inicie o servidor:
   ```bash
   php artisan serve
   ```

## Credenciais de Teste (Geradas pelo Seeder)

- **E-mail:** `aluno@fiecfy.com`
- **Senha:** `123456`

## Documentação de Rotas

Importe o arquivo `FIECfy_ThunderClient_Collection.json` no Thunder Client ou Postman.
