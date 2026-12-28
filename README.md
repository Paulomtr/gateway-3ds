# Gateway 3DS (simulador)

Um gateway de pagamentos que fiz em PHP e Laravel para estudar autenticação
inspirada no 3D Secure. Não é certificado e usa só dados fictícios.

## O que ele faz

Você cria um pagamento e um emissor simulado decide o resultado pelo final do cartão:

- `0000`: recusado
- `9999`: pede um código (no teste, `123456`)
- qualquer outro: aprovado

Se o mesmo pedido chegar duas vezes com a mesma `Idempotency-Key`, a API
devolve o pagamento já criado. Se a chave vier com outros dados, responde 409.

## Como rodar

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate
    php artisan serve

## Testes

    php artisan test

## O que falta

Autenticação da API, envio de webhook em fila, Docker e CI.