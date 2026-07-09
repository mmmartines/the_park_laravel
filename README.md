# The Park 🎢

Bem-vindo ao repositório do **The Park**, o sistema de gestão e bilheteria de um dos parques de diversões mais incríveis! Este sistema foi projetado para gerenciar a venda de ingressos, controle de capacidade das atrações, pacotes promocionais e inteligência de negócios (BI) através de dashboards interativos.

## 🚀 Tecnologias Utilizadas

O projeto foi construído utilizando as melhores práticas do ecossistema moderno:

- **Backend:** PHP 8+ com [Laravel](https://laravel.com/) (Framework robusto e elegante).
- **Banco de Dados:** Microsoft SQL Server (via driver `sqlsrv`).
- **Frontend:** 
  - HTML5 & CSS3 (com um tema lúdico, moderno e ergonômico).
  - [Bootstrap 5](https://getbootstrap.com/) para responsividade.
  - [FontAwesome](https://fontawesome.com/) para a iconografia mágica.
- **Gráficos e Relatórios:**
  - [Chart.js](https://www.chartjs.org/) para a plotagem dos dados de BI.
  - [html2pdf.js](https://ekoopmans.github.io/html2pdf.js/) para exportação de dashboards.

## ✨ Principais Funcionalidades

- **Controle de Acesso (RBAC):** Sistema inteligente de perfis onde:
  - **Administrador:** Acesso irrestrito (inclusive gestão de outros funcionários).
  - **Gerente:** Acesso total à operação do parque (bilheteria, cadastro de brinquedos, relatórios), exceto gestão de usuários.
  - **Cliente:** Acesso à vitrine de atrações, pacotes e ao "Carrinho Mágico" para compra de ingressos para si.
- **Gestão de Atrações:** Controle de sessões e limite máximo de capacidade por horário, impedindo superlotação.
- **Bilheteria (PDV):** Gerentes podem vender ingressos diretamente para os clientes registrados no sistema.
- **Dashboard de Business Intelligence:** Painel completo para gestores com:
  - Faturamento e Volume de Vendas.
  - Gráficos demográficos de faixa etária do público.
  - Identificação de sazonalidade (dias e meses mais movimentados).
  - Exportação nativa para PDF.

## ⚙️ Pré-requisitos

Para rodar este projeto localmente, sua máquina precisará de:

1. **PHP 8.x** instalado e configurado nas variáveis de ambiente.
2. **Composer** (Gerenciador de pacotes do PHP).
3. **Microsoft SQL Server** (Pode ser o SQLExpress).
4. Extensões do PHP habilitadas no seu `php.ini`:
   - `pdo_sqlsrv` e `sqlsrv` (Essenciais para conectar ao SQL Server).
   - `fileinfo`, `mbstring`, `openssl`.

## 🛠️ Como Configurar e Rodar o Projeto

Siga as etapas abaixo para colocar o parque para funcionar na sua máquina:

### 1. Clone ou extraia o repositório
Certifique-se de estar dentro da pasta do projeto via terminal (PowerShell/CMD).

### 2. Instale as dependências
Rode o comando do Composer para baixar o núcleo do Laravel e bibliotecas:
```bash
composer install
```

### 3. Configure o Banco de Dados (.env)
Copie o arquivo `.env.example` para `.env` (se ainda não existir).
Abra o `.env` e certifique-se de que a conexão do banco aponta para a sua instância do SQL Server:
```env
DB_CONNECTION=sqlsrv
DB_HOST=localhost
DB_PORT=1433
DB_DATABASE=db_the_park
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```
*(Dica: Se usar autenticação do Windows no SQL Server, dependendo da configuração do PDO, você pode omitir usuário e senha e confiar na camada do SO).*

### 4. Gere a chave da aplicação
```bash
php artisan key:generate
```

### 5. Rode as Migrations e Seeds
Isso vai criar todas as tabelas mágicas do parque e popular o banco com o Administrador padrão:
```bash
php artisan migrate --seed
```
O comando acima criará o seguinte usuário para você acessar o sistema:
- **E-mail:** `adm@thepark.com`
- **Senha:** `admin123`

### 6. Suba o servidor local
Inicie o motor do parque:
```bash
php artisan serve
```
Acesse no seu navegador: `http://localhost:8000`

---
🎡 *Desenvolvido para garantir que a magia aconteça com segurança, performance e um design de brilhar os olhos!*
