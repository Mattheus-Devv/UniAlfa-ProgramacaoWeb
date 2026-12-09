$ErrorActionPreference = 'Stop'
Push-Location (Split-Path $PSScriptRoot -Parent)
try {
    docker compose up --build -d --wait
    if ($LASTEXITCODE -ne 0) { throw 'Falha ao iniciar aplicação.' }
    foreach ($suite in @('unidade', 'testes', 'frontend-testes')) {
        docker compose --profile testes run --build --rm $suite
        if ($LASTEXITCODE -ne 0) { throw "Falha na suíte $suite" }
    }
    docker compose --profile testes run --rm -e TEMA=papelaria testes php /app/tests/loja.php
    if ($LASTEXITCODE -ne 0) { throw 'Falha nos testes de produtos e pedidos.' }
    Write-Host 'Todas as suítes passaram.'
} finally { Pop-Location }
