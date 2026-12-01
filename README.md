# Observatório Orionis — Sistema de Gerenciamento de Clube de Astronomia Amadora

Sistema web completo desenvolvido em **PHP 8+ (puro, arquitetura MVC)**, **MySQL**, **Bootstrap 5.3+**, **Bootstrap Icons**, **Vanilla JS** e **Dompdf** para gerenciamento completo de um Clube de Astronomia Amadora com tema visual **Dark Space**.

---

## Principais Funcionalidades

- **Autenticação e Segurança:** Login/Logout com sessões PHP nativas, senhas criptografadas (`password_hash` / `password_verify`), proteção de todas as rotas internas, níveis de acesso (`admin` e `membro`), tokens CSRF em formulários POST e queries 100% parametrizadas via PDO.
- **Dashboard Analítico:** Cards KPI (membros ativos, próximos eventos, total de registros, equipamentos disponíveis), agenda dos próximos eventos, registros recentes e barras estatísticas por condição do céu e tipo de objeto.
- **CRUDs Completos com Paginação e Upload:**
  - Membros (integrado à tabela `usuarios` com upload opcional de foto)
  - Equipamentos (patrimônio do clube ou de membros individuais)
  - Locais de Observação (qualidade do céu, coordenadas e situação)
  - Eventos de Observação (com busca avançada)
  - Objetos Celestes (tipo, magnitude aparente e constelação)
  - Registros de Observação (com upload opcional de imagem e busca avançada)
  - Meu Perfil (edição de dados pessoais, foto e alteração de senha)
- **Busca Avançada:**
  - **Registros de Observação:** filtros por palavra-chave, tipo de objeto celeste, período (`data_inicio` e `data_fim`), local, equipamento e condições do céu + botão **Limpar Filtros**.
  - **Eventos:** filtros por palavra-chave, tipo de evento, status, local, qualidade do céu e período + botão **Limpar Filtros**.
- **Diário de Observações em PDF:** Geração de relatório profissional com Dompdf filtrado por período, membro e condições do céu, com spinner de carregamento e download como `diario_observacoes_AAAA-MM-DD.pdf`.

---

## Estrutura de Pastas

```text
projeto_dev_web/
├── assets/
│   ├── css/style.css          # Design System Dark Space
│   └── js/app.js              # Validações, modais, previews e spinner PDF
├── config/
│   ├── config.php             # Constantes da aplicação e sessão
│   └── database.php           # Conexão PDO singleton
├── controllers/               # Controllers MVC
├── database/
│   └── schema.sql             # Script SQL completo + dados de exemplo
├── includes/                  # Helpers, autenticação, flash, CSRF e upload
├── lib/
│   └── dompdf/                # Dompdf v3.1.6 pronto para uso imediato
├── models/                    # Models PDO com prepared statements
├── uploads/
│   ├── membros/               # Fotos dos membros
│   └── registros/             # Imagens dos registros de observação
├── views/                     # Layouts e templates Bootstrap 5.3+
├── composer.json
├── index.php                  # Front controller
└── README.md
```

---

## Requisitos de Ambiente

- **PHP 8.0 ou superior** (extensões `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `dom`)
- **MySQL 8.0+** ou **MariaDB 10.4+**
- **XAMPP**, **Laragon**, **WAMP** ou servidor Apache/Nginx/PHP embutido

---

## Passo a Passo de Instalação (XAMPP / Laragon)

1. **Copie a pasta do projeto** para o diretório público do seu servidor local:
   - No **XAMPP**: `C:\xampp\htdocs\projeto_dev_web` (ou `/opt/lampp/htdocs/projeto_dev_web`)
   - No **Laragon**: `C:\laragon\www\projeto_dev_web`

2. **Inicie os serviços** **Apache** e **MySQL** no painel do XAMPP ou Laragon.

3. **Importe o banco de dados:**
   - Acesse o **phpMyAdmin** (`http://localhost/phpmyadmin`) ou utilize o terminal MySQL.
   - Importe o arquivo `database/schema.sql`.
   - Esse script cria automaticamente o banco `clube_astronomia`, todas as 7 tabelas com chaves estrangeiras e insere registros realistas de exemplo.

4. **Configure a conexão (se necessário):**
   - Por padrão, `config/database.php` conecta em `127.0.0.1`, banco `clube_astronomia`, usuário `root` e senha vazia (`''`).
   - Caso seu MySQL utilize outra senha ou usuário, ajuste as constantes em `config/database.php` (ou defina as variáveis de ambiente `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

5. **Permissão de escrita em `uploads/` (Linux/macOS):**
   ```bash
   chmod -R 775 uploads/
   ```

6. **Biblioteca de PDF (Dompdf):**
   - O projeto já inclui o **Dompdf** pronto para uso em `lib/dompdf/autoload.inc.php`, sem necessidade de executar o Composer.
   - Se preferir gerenciar via Composer, basta executar `composer install`.

7. **Acesse no navegador:**
   - XAMPP: `http://localhost/projeto_dev_web/`
   - Laragon: `http://localhost/projeto_dev_web/` ou `http://projeto_dev_web.test/`

---

## Credenciais Padrão para Demonstração

| Perfil | E-mail | Senha | Permissões |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@astronomia.org` | `Admin@123` | Acesso total a todos os CRUDs, exclusões e relatórios |
| **Membro** | `membro@astronomia.org` | `Membro@123` | Consulta de catálogos, registro/edição das próprias observações, perfil e PDF |
