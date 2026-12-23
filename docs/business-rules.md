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
