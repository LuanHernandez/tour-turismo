# COINPEL — Gestão de viagens

Sistema monolítico em Laravel 12 para administrar veículos, motoristas, viagens e contas administrativas. A interface utiliza Blade e Tailwind CSS.

## Configuração local

Requisitos: PHP compatível com o Laravel 12, Composer, Node.js, npm e PostgreSQL com a extensão PHP `pdo_pgsql` habilitada.

1. Instale as dependências com `composer install` e `npm install`.
2. Copie `.env.example` para `.env` e configure as credenciais do PostgreSQL. Crie o banco indicado em `DB_DATABASE`.
3. Execute `php artisan key:generate` e `php artisan migrate`.
4. Crie o administrador inicial com `php artisan db:seed --class=AdminUserSeeder` e informe os dados solicitados.
5. Compile os recursos com `npm run build` e inicie o servidor com `php artisan serve`.
6. Acesse o endereço exibido pelo servidor. No PowerShell, se a execução de scripts estiver bloqueada, use `npm.cmd` no lugar de `npm`.

No primeiro acesso, o administrador deve substituir a senha temporária.

## API REST

`GET /api/trips` retorna todas as viagens em JSON, na propriedade `data`. O endpoint é público na configuração atual.

Exemplo de consulta local no PowerShell

```powershell
Invoke-RestMethod http://127.0.0.1:8000/api/trips
```

## Testes

Execute `php artisan test`. A suíte usa SQLite em memória, conforme `phpunit.xml`, e não altera o banco PostgreSQL local.

## Documentação

- [Regras de negócio](docs/business-rules.md)
- [Notas para apresentação](docs/presentation-notes.md)
- [Roteiro do vídeo](docs/roteiro-video.md)
