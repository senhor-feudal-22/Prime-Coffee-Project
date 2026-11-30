# Hyperswitch e rastreamento de pedidos

## Configuração do servidor

O checkout usa o HyperLoader oficial no navegador e cria intenções de pagamento pelo endpoint PHP. O segredo da API nunca deve ser colocado em HTML ou JavaScript. Configure estas variáveis no ambiente do Apache/PHP (não as grave no repositório):

- `HYPERSWITCH_API_KEY`: chave secreta da API.
- `HYPERSWITCH_PROFILE_ID`: perfil com os métodos habilitados.
- `HYPERSWITCH_PUBLISHABLE_KEY`: chave pública do mesmo ambiente.
- `HYPERSWITCH_BASE_URL`: `https://sandbox.hyperswitch.io` em testes ou `https://api.hyperswitch.io` em produção.
- `HYPERSWITCH_WEBHOOK_SECRET`: valor `payment_response_hash_key` configurado no perfil de pagamento, usado para validar `X-Webhook-Signature-512`.
- `ORDER_TRACKING_SECRET`: chave aleatória persistente de pelo menos 32 caracteres para assinar os códigos dos recibos. Em desenvolvimento, se ausente, uma chave é gerada e persistida em `primecoffee_secrets`; em produção a variável é obrigatória.
- `APP_BASE_URL`: URL raiz do projeto; no XAMPP, normalmente `http://localhost/ProgramaTCC`.

Reinicie o Apache depois de atualizar variáveis de ambiente. Habilite a extensão PHP cURL. A conexão deve usar HTTPS em produção.

## Rotas

- `Clientes/Processos/submit_order.php`: valida CSRF, calcula preços no banco, grava o pedido e gera o código assinado do recibo.
- `Clientes/Processos/create_payment.php`: cria uma intenção Hyperswitch para pedido online e devolve somente `payment_id`, `client_secret`, chave pública e endpoint do SDK.
- `Clientes/Processos/hyperswitch_webhook.php`: endpoint público de webhook. Cadastre `https://<domínio>/ProgramaTCC/Cafeteria/Clientes/Processos/hyperswitch_webhook.php` no perfil Hyperswitch.
- `Clientes/Home/public/rastrear_pedido.php`: consulta o pedido pelo código de recibo; a tela atualiza o status a cada 10 segundos.
- `Funcionarios/AbaFuncionarios/caixa.php`: confirmação manual de PIX e aprovação de pedidos pagos/na entrega; os itens e valores aparecem na fila.
- `Funcionarios/AbaFuncionarios/barista.php` e `entregador.php`: acompanhamento dos itens nas filas de preparo e entrega.

O evento de webhook é validado sobre o corpo bruto com HMAC-SHA512, conforme a documentação do Hyperswitch. O banco também confere o valor em centavos e a moeda BRL antes de alterar o pedido. O estado pago só é gravado após evento assinado de pagamento concluído/capturado; a tela de retorno do navegador não confirma pagamentos. Eventos de estorno são registrados por `refund_id`; a aplicação só marca um pedido como estornado/cancelado quando a soma dos estornos confirmados alcança o valor total.

## Banco de dados

`sql/conecta.php` adiciona as colunas de integração a bancos existentes. Para uma instalação nova, `sql/setup-database.sql` já declara as mesmas colunas e índices. Faça backup antes de atualizar uma base de produção.

## Fluxo operacional

- Todos os pedidos são registrados com status `Aguardando Aprovação` (Pendente).
- Dinheiro na entrega: pagamento `na_entrega`, aguardando aprovação da equipe.
- PIX/cartão (online): pagamento inicia como `pendente`; o pedido permanece como pendente, mas só pode ser aprovado após a confirmação do pagamento.
- Confirmação online: somente webhook assinado de sucesso marca o pagamento como `pago`.
- Aprovação do gerente/caixa: encaminha para preparo e baixa o estoque uma vez.
- Falha de pagamento: mantém o pedido fora da fila de preparo; o cliente pode tentar novamente pelo recibo.

Cancelamentos de pedidos com pagamento já capturado são bloqueados no painel até que o gerente processe o estorno no Hyperswitch Dashboard. A integração não solicita estornos automaticamente. Após o estorno, o webhook `refund_succeeded` atualiza o status automaticamente quando o total estornado cobrir o valor do pedido; estornos parciais não cancelam a ordem.

Configure métodos de pagamento e conectores compatíveis com BRL no Hyperswitch Dashboard antes de testar. Não use cartões reais no ambiente sandbox. Testes em produção dependem de credenciais e chaves emitidas pelo Hyperswitch/PSP, endpoint HTTPS público e configuração do webhook.
