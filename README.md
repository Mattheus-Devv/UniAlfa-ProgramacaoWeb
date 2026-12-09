# Papel & Cia

Projeto didático baseado no cadastro de pessoas fornecido em aula. Mantém HTML/CSS/JavaScript puros, API PHP em camadas, SQLite/PDO e Docker, sem frameworks ou dependências npm.

## Executar

Com Docker Desktop aberto em modo Linux, nesta pasta:

```sh
docker compose up --build -d
```

Abra http://localhost:8080. API: http://localhost:8081.
Para parar sem perder dados: `docker compose down`. Dados ficam no volume próprio do projeto. `docker compose down -v` apaga os dados.

## Funcionalidades e regras

- Pessoas: CRUD original preservado, com nome, CPF único e válido, RG e genitora.
- Produtos: nome, categoria e preço positivo até 999999,99. Cadastro, listagem, edição e exclusão.
- Pedidos: pessoa cadastrada e de 1 a 50 produtos distintos; quantidades inteiras de 1 a 999. Consulta, edição e cancelamento. Cancelado não pode ser editado.
- Total calculado no servidor em centavos; preço registrado no pedido é preservado quando o produto muda. Ao editar, itens já existentes mantêm o preço original; itens novos usam o preço atual.
- Pessoas e produtos vinculados a pedidos não podem ser excluídos, mesmo após cancelamento, para preservar o histórico.
- Sem login, estoque, pagamento ou entrega. Use dados fictícios.

## Estrutura

Frontend e backend continuam separados; Controller traduz HTTP, Service aplica regras, Repository acessa SQLite, Domain valida produtos. Pedidos são gravados em transação. As tabelas novas são produtos, pedidos e pedido_itens; pessoas permanece intacta. Validação acontece no navegador e no servidor.

## API

As rotas originais /pessoas e /health foram mantidas. /produtos e /pedidos aceitam GET e POST; /produtos/{id} e /pedidos/{id} aceitam GET, PUT e DELETE. DELETE de pedido significa cancelar. Respostas seguem data ou error, como no projeto original.

## Testes

```sh
docker compose --profile testes run --rm unidade
docker compose --profile testes run --rm testes
docker compose --profile testes run --rm frontend-testes
```

Teste manual: cadastre pessoa, produto e pedido; edite quantidades; consulte o total; cancele o pedido; recarregue e confirme persistência. O projeto irmão usa outras portas e volume independente.

Para executar todas as suítes no PowerShell, a partir desta pasta:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/testar.ps1
```

A suíte adicional de produtos/pedidos pode ser executada com `docker compose --profile testes run --rm -e TEMA=papelaria testes php /app/tests/loja.php`. Ela cria registros fictícios identificados como teste e mantém pedidos cancelados para conferir o histórico. O README original foi preservado em README-BASE.md como referência; use este README para executar esta versão.
