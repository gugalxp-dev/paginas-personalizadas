# Sistema de Páginas Personalizadas

Sistema web desenvolvido em Laravel + Docker para criação de páginas personalizadas e interativas.

## 🚀 Funcionalidades

- **Landing Page** atrativa apresentando o serviço
- **Wizard de criação** em 6 etapas:
  1. Informações básicas (título, descrição)
  2. Escolha de tema visual
  3. Upload de imagens (carrossel)
  4. Upload de música de fundo
  5. Preview da página
  6. Dados do usuário e pagamento
- **Sistema de pagamento** simulado (PIX/Cartão)
- **Páginas públicas** com URL única e permanente
- **Sistema de recuperação** por e-mail
- **Design responsivo** e moderno

## 🛠 Tecnologias

- **Backend**: Laravel 10, PHP 8.2, MySQL 8.0
- **Frontend**: Blade Templates, Bootstrap 5, JavaScript/jQuery
- **Infraestrutura**: Docker, Docker Compose
- **Uploads**: Sistema de storage do Laravel
- **Banco de dados**: MySQL com migrations

## 📋 Pré-requisitos

- Docker
- Docker Compose
- Git

## 🔧 Instalação e Configuração

### 1. Clone o repositório
```bash
git clone <url-do-repositorio>
cd paginas-personalizadas
```

### 2. Configure o ambiente
```bash
# Copie o arquivo de ambiente
cp .env.example .env

# O arquivo .env já está configurado para Docker
# Não é necessário alterar as configurações de banco
```

### 3. Suba os containers
```bash
# Construir e iniciar os containers
docker-compose up -d --build

# Aguarde alguns minutos para o MySQL inicializar completamente
```

### 4. Configure o Laravel
```bash
# Acesse o container da aplicação
docker-compose exec app bash

# Instale as dependências
composer install

# Gere a chave da aplicação
php artisan key:generate

# Execute as migrations
php artisan migrate

# Configure o storage
php artisan storage:link

# Saia do container
exit
```

## 🌐 Acessando o Sistema

Após a instalação, o sistema estará disponível em:

- **Aplicação**: http://localhost:8000
- **phpMyAdmin**: http://localhost:8080
  - Usuário: `laravel`
  - Senha: `laravel123`

## 📁 Estrutura do Projeto

```
paginas-personalizadas/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php          # Landing page
│   │   ├── PageController.php          # Wizard de criação
│   │   ├── PaymentController.php       # Sistema de pagamento
│   │   └── PublicController.php        # Páginas públicas
│   └── Models/
│       ├── Page.php                    # Model da página
│       └── Upload.php                  # Model de uploads
├── database/migrations/                # Estrutura do banco
├── resources/views/
│   ├── layouts/app.blade.php          # Layout base
│   ├── home.blade.php                 # Landing page
│   ├── pages/                         # Wizard (6 etapas)
│   ├── payment/                       # Telas de pagamento
│   └── public/                        # Páginas públicas
├── routes/web.php                     # Rotas da aplicação
├── docker-compose.yml                # Configuração Docker
├── Dockerfile                        # Imagem da aplicação
└── README.md                         # Esta documentação
```

## 🎯 Como Usar

### 1. Acesse a Landing Page
- Vá para http://localhost:8000
- Clique em "Criar Minha Página"

### 2. Siga o Wizard
1. **Informações**: Digite título e descrição
2. **Tema**: Escolha o visual (romântico, aniversário, etc.)
3. **Imagens**: Faça upload das fotos (arrastar e soltar)
4. **Música**: Adicione áudio de fundo (opcional)
5. **Preview**: Visualize como ficará
6. **Dados**: Informe nome e e-mail

### 3. Pagamento (Simulado)
- Escolha PIX ou Cartão
- O pagamento é simulado - clique em "Confirmar"
- Receba o link da página criada

### 4. Compartilhe
- Use o link único gerado
- A página fica disponível permanentemente
- Acesse via: http://localhost:8000/p/TOKEN_UNICO

## 🔄 Comandos Úteis

### Docker
```bash
# Iniciar containers
docker-compose up -d

# Parar containers
docker-compose down

# Ver logs
docker-compose logs -f app

# Reconstruir containers
docker-compose up -d --build
```

### Laravel (dentro do container)
```bash
# Acessar container
docker-compose exec app bash

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Executar migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback
```

### Banco de Dados
```bash
# Backup do banco
docker-compose exec db mysqldump -u laravel -p paginas_personalizadas > backup.sql

# Restaurar backup
docker-compose exec -i db mysql -u laravel -p paginas_personalizadas < backup.sql
```

## 🎨 Personalização

### Temas
Os temas estão definidos em `PageController.php` e podem ser customizados:
- `romantic`: Rosa/vermelho para declarações
- `birthday`: Laranja para aniversários
- `wedding`: Roxo claro para casamentos
- `memorial`: Cinza para homenagens
- `celebration`: Azul para celebrações
- `default`: Gradiente padrão

### Layouts
- Edite `resources/views/layouts/app.blade.php` para o layout geral
- Customize `resources/views/public/show.blade.php` para as páginas públicas

### Estilos
- CSS personalizado está no layout base
- Use Bootstrap 5 para componentes
- Font Awesome para ícones

## 🔒 Segurança

### Uploads
- Validação de tipos de arquivo (imagens: jpg, png, gif / áudio: mp3, wav, ogg)
- Limite de tamanho (5MB para imagens, 10MB para áudio)
- Nomes de arquivo randomizados
- Storage isolado por página

### Dados
- Validação de formulários
- Proteção CSRF
- Sanitização de inputs
- UUIDs para identificação única

## 🚀 Deploy em Produção

### 1. Servidor
- Configure um servidor com Docker
- Clone o repositório
- Configure domínio e SSL

### 2. Variáveis de Ambiente
```bash
# Edite o .env para produção
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seudominio.com

# Configure banco de produção
DB_HOST=seu_host_mysql
DB_DATABASE=sua_base_producao
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha_segura
```

### 3. Gateway de Pagamento
- Integre com Mercado Pago, PagSeguro ou similar
- Edite `PaymentController.php`
- Configure webhooks reais

### 4. E-mail
- Configure SMTP no .env
- Implemente envio real em `PublicController.php`

## 🐛 Troubleshooting

### Container não inicia
```bash
# Verifique logs
docker-compose logs

# Reconstrua
docker-compose down
docker-compose up -d --build
```

### Erro de permissão
```bash
# Ajuste permissões
sudo chown -R $USER:$USER .
chmod -R 755 storage bootstrap/cache
```

### Banco não conecta
```bash
# Aguarde MySQL inicializar
docker-compose logs db

# Teste conexão
docker-compose exec app php artisan migrate:status
```

### Upload não funciona
```bash
# Verifique storage link
docker-compose exec app php artisan storage:link

# Verifique permissões
ls -la public/storage
```

## 📞 Suporte

Para dúvidas ou problemas:
1. Verifique os logs: `docker-compose logs`
2. Consulte a documentação do Laravel
3. Verifique as configurações do Docker

## 📄 Licença

Este projeto é de uso livre para fins educacionais e comerciais.

---

**Desenvolvido com ❤️ usando Laravel + Docker**

