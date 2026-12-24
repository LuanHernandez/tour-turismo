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

## Viagens — planejamento

- A viagem terá origem, destino, horários de partida e chegada e vínculos com motorista e veículo.
- O horário de chegada deve ser posterior ao de partida. A compatibilidade da CNH será validada na data da viagem.
- A API REST deverá listar as viagens em JSON. Atualizar estas notas após implementar e testar o módulo.

## Sugestão de demonstração

1. Apresentar o objetivo e a arquitetura.
2. Demonstrar login e troca de senha no primeiro acesso com uma conta de teste.
3. Cadastrar, editar e excluir dados fictícios nos módulos concluídos. Mostrar uma validação de duplicidade.
4. Demonstrar viagens e API quando implementadas, incluindo a regra de habilitação.
5. Mostrar a interface em tela estreita, explicar um trecho de código e comentar o aprendizado.

Revisar o roteiro e gravar o vídeo final em até 15 minutos. Evitar exibir senhas, dados pessoais reais e o conteúdo do `.env`.

## Revisão visual do Figma

- A referência de usuários mostra barra lateral roxa com logotipo, ações de adicionar e filtrar, pesquisa, perfil e tabela com menu de ações por linha.
- As telas atuais usam um layout inicial. A aproximação ao Figma, incluindo navegação e responsividade, ainda precisa ser revisada.

## Frames de viagens no Figma

- Foram visualizados dois frames no link da referência, a listagem e o formulário de edição.
- A lista mostra status, nome, data, horário, rota, veículo, regra e motorista, com pesquisa, filtro e ações por linha.
- O formulário mostra nome da viagem, regra, data, horário de saída, origem, destino, valor da passagem avulsa, veículo, número de passageiros e motorista. Há também o rótulo matrícula, cujo significado precisa ser confirmado antes de definir o campo.
- O modelo inicial cobre origem, destino, partida, chegada e vínculos. Planejar uma nova migration para os campos adicionais, preservando o histórico da migration já executada.
- A chegada consta no enunciado e continua necessária. Validar lotação, horários e compatibilidade da CNH ao implementar a viagem.

## Frames de veículos no Figma

- A listagem mostra prefixo, placa, modelo, chassi, tipo de veículo, capacidade e ano, com pesquisa, filtro e ações por linha.
- O formulário lateral mostra nome de identificação, placa, modelo, chassi, capacidade, tipo de ônibus, opção como Semi-Leito, ano e comodidades.
- O cadastro atual já possui parte dos campos. Revisar a presença do prefixo no formulário, a opção de poltrona e as comodidades, além de aproximar o formulário lateral e a navegação do Figma.

## Frames de motoristas no Figma

- A listagem usa cartões com foto, nome e e-mail, com pesquisa, filtro e menu de ações.
- O formulário lateral apresenta dados pessoais, incluindo nascimento, matrícula, CPF e RG, além de endereço e contato.
- O perfil lateral mostra foto, dados pessoais, endereço e contato, com ações de edição.
- O cadastro atual inclui CNH, categoria e validade para as regras de viagens. Será necessário avaliar os campos adicionais do Figma e aproximar a interface dos cartões e painéis laterais.

## Medidas verificadas no Figma

- Frame de login “Entrada”: 1440 × 1024 px, fundo branco #FFFFFF.
- Retângulo roxo do login: #593E75. Substituir a aproximação usada atualmente na interface quando revisar os estilos.
- Texto “Faça login:”: Roboto, peso 500, 20 px, cor #383838. A camada mede 97 × 15 px no Figma.
- Os valores foram lidos no painel de propriedades da sessão autenticada.

## Estrutura de viagens

- O modelo Trip relaciona cada viagem a um veículo e um motorista. As chaves estrangeiras impedem excluir registros vinculados.
- Uma migration adicional incluiu nome, regra, valor da passagem e quantidade de passageiros, preservando a migration inicial.
- As migrations foram executadas. A validação de horários, lotação e CNH será implementada no controller.

## API REST — RNF03

- O mesmo projeto Laravel expõe GET /api/trips para consultar todas as viagens em JSON.
- A resposta contém uma lista em data com campos da viagem e o identificador do veículo. CPF e CNH dos motoristas ficam fora da resposta.
- O endpoint é público nesta versão. O acesso foi conferido no navegador com uma viagem cadastrada.
- Demonstrar a rota na apresentação e comparar os dados com a listagem do painel.

## Gestão de usuários e navegação

- A listagem de usuários permite pesquisar por nome ou e-mail e ordenar os resultados.
- O menu de ações oferece edição, bloqueio, desbloqueio e exclusão. O bloqueio impede novos logins e encerra a sessão na próxima requisição.
- A conta atual não pode bloquear ou excluir a si mesma. As ações foram cobertas por testes automatizados.
- O perfil usa a inicial do nome. As notificações permanecem indisponíveis.
- Os SVGs fornecidos pelo Figma foram incorporados à navegação e aos menus de usuários.
- A edição e o cadastro de usuários abrem um painel lateral. A senha existente nunca é exibida, e uma nova senha exige confirmação.
- A pesquisa de usuários é enviada após uma pausa na digitação. O filtro permite ordenar a listagem.
- Clientes, Estatísticas, Contratos e Pacotes aparecem na navegação como opções ainda indisponíveis.

## Listagem de viagens

- A listagem permite pesquisar pelo nome, origem, destino, regra, veículo, prefixo ou motorista.
- O filtro de status oferece Cancelada, Em andamento e Concluída. A listagem conserva os filtros ao trocar de página.
- O administrador define o status na edição. A escolha é salva e exibida como texto na listagem. Registros antigos sem status aparecem como Em andamento.
- O formulário de viagem organiza os dados da viagem, do veículo e do motorista em seções. A matrícula exibida vem do cadastro do motorista.

## Motoristas

- A listagem usa cartões com foto, nome e e-mail. A pesquisa consulta nome, e-mail e matrícula, e o filtro permite selecionar a categoria da CNH.
- O perfil e o formulário de edição abrem em um painel lateral. Dados pessoais e endereço são opcionais, preservando os cadastros existentes.
- As fotos ficam no armazenamento privado e são servidas pela rota autenticada. Um motorista vinculado a uma viagem não pode ser excluído.
- Os frames Home 2, 3 e 4 mostram dois cartões por linha, o menu Editar/Deletar e os painéis laterais de edição e perfil. O perfil permite atualizar a foto e editar os grupos de dados.

## Veículos

- A lista apresenta prefixo, placa, modelo, chassi, tipo, capacidade e ano, com pesquisa e filtro.
- O painel lateral permite cadastrar e editar o veículo, sua bancada e as comodidades usando os SVGs fornecidos.
- Veículos vinculados a viagens não podem ser excluídos. Ônibus rodoviário e urbano usam a validação de CNH das viagens.
