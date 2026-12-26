# Roteiro do vídeo — COINPEL

Duração sugerida de 10 a 12 minutos. Use dados fictícios e ensaie antes de gravar. Mantenha senhas, CPF, CNH e o arquivo `.env` fora da gravação.

## 1. Apresentação — 0:00 a 0:45

**Falar** “Meu projeto é um sistema de gestão de viagens de turismo para a COINPEL. Ele permite administrar veículos, motoristas, viagens e contas de administradores.”

**Mostrar** A tela de login e o nome do sistema.

## 2. Tecnologias — 0:45 a 1:45

**Falar** “Usei Laravel 12 em arquitetura monolítica, PostgreSQL para persistência e Blade com Tailwind CSS na interface. O Vite compila os recursos. A organização MVC separa os modelos, os controllers e as telas.”

**Mostrar** No editor, `routes/web.php`, `app/Models/Trip.php` e uma migration em `database/migrations`.

## 3. Acesso — 1:45 a 2:45

**Falar** “O Laravel autentica o administrador e as senhas são armazenadas com hash. No primeiro acesso, a senha temporária precisa ser substituída.”

**Mostrar** Entrar com uma conta de teste. Se houver uma conta nova de demonstração, mostrar a troca de senha sem revelar os valores.

## 4. Veículos e motoristas — 2:45 a 5:15

**Falar** “Os veículos têm prefixo, placa, capacidade e comodidades. Os motoristas têm dados pessoais, categoria e validade da CNH. O motorista pode ser cadastrado antes de receber um veículo.”

**Mostrar** Cadastrar um veículo fictício, selecionar comodidades e editar. Abrir um motorista de teste e mostrar a categoria e a validade sem expor dados pessoais reais.

## 5. Viagens e validações — 5:15 a 7:45

**Falar** “Na viagem, o sistema associa veículo e motorista, verifica a lotação, as datas e a compatibilidade da CNH. O status pode ser Cancelada, Em andamento ou Concluída.”

**Mostrar** Criar uma viagem futura válida. Tentar uma combinação incompatível de CNH e veículo e mostrar a mensagem de validação. Editar o status e usar pesquisa ou filtro.

## 6. API REST — 7:45 a 8:45

**Falar** “O mesmo projeto oferece o endpoint GET /api/trips, que lista as viagens em JSON. Ele está disponível publicamente nesta versão.”

**Mostrar** Abrir `http://127.0.0.1:8000/api/trips` no navegador e relacionar os campos à viagem cadastrada.

## 7. Administração e responsividade — 8:45 a 10:15

**Falar** “Também implementei a gestão de administradores e a navegação adaptada para telas menores.”

**Mostrar** A lista de usuários e o painel de cadastro. No Chrome, usar `Ctrl + Shift + I` e `Ctrl + Shift + M` para mostrar a versão celular.

## 8. Encerramento — 10:15 a 11:00

**Falar** “Durante o projeto, pratiquei validação no servidor, relacionamentos no banco, autenticação, testes e versionamento com Git. Os testes automatizados cobrem os principais fluxos e a listagem da API.”

**Mostrar** Opcionalmente, executar `php artisan test` antes da gravação e mostrar o resultado. Finalizar com o painel.

## Antes de gravar

- Inicie o servidor e confirme que o banco está disponível.
- Prepare conta e registros fictícios para a demonstração.
- Confira a API e os fluxos que serão exibidos.
- Use uma janela sem notificações e confira o áudio.
