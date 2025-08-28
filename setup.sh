#!/bin/bash

echo "🚀 Configurando Sistema de Páginas Personalizadas..."

# Verificar se Docker está instalado
if ! command -v docker &> /dev/null; then
    echo "❌ Docker não encontrado. Instale o Docker primeiro."
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose não encontrado. Instale o Docker Compose primeiro."
    exit 1
fi

echo "✅ Docker encontrado"

# Copiar arquivo de ambiente se não existir
if [ ! -f .env ]; then
    echo "📝 Copiando arquivo de ambiente..."
    cp .env.example .env
fi

echo "🐳 Iniciando containers Docker..."
docker-compose up -d --build

echo "⏳ Aguardando MySQL inicializar (30 segundos)..."
sleep 30

echo "🔧 Configurando Laravel..."

# Instalar dependências
docker-compose exec -T app composer install --no-interaction

# Gerar chave da aplicação
docker-compose exec -T app php artisan key:generate --force

# Executar migrations
echo "📊 Criando tabelas do banco de dados..."
docker-compose exec -T app php artisan migrate --force

# Configurar storage
echo "📁 Configurando storage..."
docker-compose exec -T app php artisan storage:link

# Limpar cache
docker-compose exec -T app php artisan config:clear
docker-compose exec -T app php artisan cache:clear

echo ""
echo "🎉 Sistema configurado com sucesso!"
echo ""
echo "📍 Acesse o sistema em:"
echo "   🌐 Aplicação: http://localhost:8000"
echo "   🗄️  phpMyAdmin: http://localhost:8080"
echo ""
echo "📋 Credenciais do banco:"
echo "   👤 Usuário: laravel"
echo "   🔑 Senha: laravel123"
echo ""
echo "🔧 Comandos úteis:"
echo "   docker-compose logs -f app    # Ver logs"
echo "   docker-compose down           # Parar containers"
echo "   docker-compose up -d          # Iniciar containers"
echo ""
echo "📖 Consulte o README.md para mais informações"

