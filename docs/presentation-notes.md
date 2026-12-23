# Notas para a apresentação

Roteiro de apoio em português. Atualizar conforme o projeto evolui e demonstrar apenas o que estiver funcionando na revisão final.

## Estrutura e decisões

- Laravel 12 monolítico, PostgreSQL e Tailwind. O Vite prepara os arquivos de interface.
- MVC organiza modelos e acesso aos dados, controllers e telas Blade. As rotas ligam as requisições aos controllers.
- As migrations versionam a estrutura do banco. O Git registra mudanças por etapas e o GitHub recebe os commits.

## Autenticação

- O login usa a autenticação do Laravel e regenera a sessão após entrar.
- As senhas são armazenadas com hash. Novos administradores recebem uma senha temporária e precisam trocá-la no primeiro acesso.
- O middleware `EnsurePasswordChanged` redireciona quem ainda precisa trocar a senha antes de acessar os módulos protegidos.
- O Controller de usuários impede a exclusão da própria conta. As telas e rotas desse módulo ainda precisam ser concluídas e testadas.

## Veículos e motoristas

- Os módulos usam controllers de recursos para listar, cadastrar, editar e excluir. Os formulários incluem proteção CSRF e exibem erros de validação.
- Placa e prefixo identificam veículos de forma única. CPF e número de CNH são únicos no cadastro de motoristas.
- O cadastro aceita categorias individuais e combinadas de CNH. Um motorista pode ser cadastrado sem veículo vinculado.
- A compatibilidade entre CNH, veículo e data deve ser verificada ao criar a viagem. Essa validação ainda está pendente. A referência consultada está em `business-rules.md`.

## Sugestão de demonstração

1. Apresentar o objetivo e a arquitetura.
2. Demonstrar login e troca de senha no primeiro acesso com uma conta de teste.
3. Cadastrar, editar e excluir dados fictícios nos módulos concluídos. Mostrar uma validação de duplicidade.
4. Demonstrar viagens e API quando implementadas, incluindo a regra de habilitação.
5. Mostrar a interface em tela estreita, explicar um trecho de código e comentar o aprendizado.

Revisar o roteiro e gravar o vídeo final em até 15 minutos. Evitar exibir senhas, dados pessoais reais e o conteúdo do `.env`.
