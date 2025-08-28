# 🚀 Comandos para Rodar o Sistema

## Setup Automático (Recomendado)
```bash
./setup.sh
```

## Setup Manual

### 1. Iniciar containers
```bash
docker-compose up -d --build
```

### 2. Aguardar MySQL (30 segundos)
```bash
sleep 30
```

### 3. Configurar Laravel
```bash
# Acessar container
docker-compose exec app bash

# Dentro do container:
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
exit
```

## Acessar Sistema
- **Aplicação**: http://localhost:8000
- **phpMyAdmin**: http://localhost:8080 (laravel/laravel123)

## Comandos Úteis
```bash
# Ver logs
docker-compose logs -f app

# Parar sistema
docker-compose down

# Reiniciar sistema
docker-compose up -d

# Acessar container
docker-compose exec app bash

# Limpar cache (dentro do container)
php artisan cache:clear
php artisan config:clear
```

## Estrutura de URLs
- `/` - Landing page
- `/criar` - Wizard de criação
- `/p/{token}` - Página pública
- `/recuperar` - Recuperar página por e-mail

## Fluxo de Uso
1. Acesse http://localhost:8000
2. Clique em "Criar Minha Página"
3. Siga o wizard (6 etapas)
4. Simule o pagamento
5. Receba o link único
6. Compartilhe a página criada

