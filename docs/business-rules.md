# Regras de negócio

## Habilitação de motoristas

- O cadastro registra a categoria real da CNH do motorista, inclusive categorias combinadas como AB, AC, AD e AE.
- Um motorista pode ser cadastrado sem veículo ou viagem vinculados.
- Ao vincular motorista e veículo a uma viagem, o sistema deverá verificar se a categoria da CNH abrange o veículo e se a CNH está válida na data da viagem.
- Para ônibus de transporte de passageiros com lotação superior a oito lugares, considerar D, E, AD ou AE. A categoria A isolada não habilita a condução de ônibus.
- A verificação na viagem ainda será implementada. Outros tipos de veículo e exigências profissionais aplicáveis deverão ser avaliados ao definir as regras de vinculação.

Referências consultadas

- [Código de Trânsito Brasileiro, art. 143](https://www.planalto.gov.br/ccivil_03/leis/l9503compilado.htm)
- [Tabela de abrangência dos documentos de habilitação](https://www.gov.br/transportes/pt-br/assuntos/transito/conteudo-contran/resolucoes/resolucao7892020_consolidada2.pdf)

## Datas de viagens

- A partida deve ocorrer no presente ou no futuro. O limite superior definido para partida e chegada é 31/12/2099.
- A chegada deve ser posterior à partida. A validação deve ocorrer no servidor e no formulário.

## Verificação dos tipos de veículo

- Os testes manuais rejeitaram ônibus com CNH AB e carro com CNH A. O controller atual rejeita todos os tipos fora de ônibus e micro-ônibus, inclusive carros e motos com CNH compatível. A aceitação desses tipos ainda precisa ser implementada e testada.

## Extensão da validação

- A próxima versão reconhecerá carro/automóvel e moto/motocicleta, além de ônibus e micro-ônibus. O tipo deverá ser informado no campo Tipo de veículo.
- A matriz inicial será simplificada para veículos comuns. Peso bruto, configuração de reboque e exigências profissionais precisam de dados adicionais para validação completa.
