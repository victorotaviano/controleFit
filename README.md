# ControleFit – Sistema de Gerenciamento para Academia

## Requisitos
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10+
- Composer (para instalar o Dompdf)
- Servidor web (Apache/Nginx ou PHP built-in server)

---

## Instalação

### 1. Clone / extraia os arquivos
Coloque a pasta `controlefit/` dentro do seu servidor web (ex: `htdocs/` no XAMPP, `www/` no WAMP).

### 2. Crie o banco de dados
Acesse o phpMyAdmin ou execute via terminal:

```sql
mysql -u root -p < banco.sql
```

Ou importe o arquivo `banco.sql` pelo phpMyAdmin.

### 3. Configure a conexão
Edite o arquivo `conexao.php` com suas credenciais:

```php
$host     = "127.0.0.1";
$user     = "root";
$porta    = "3306";
$password = "SUA_SENHA";
$db       = "controlefit";
```

### 4. Instale o Dompdf (para relatório PDF)

```bash
cd controlefit/
composer install
```

### 5. Acesse o sistema
```
http://localhost/controlefit/
```

**Login padrão:**
- E-mail: `admin@controlefit.com`
- Senha: `admin123`

---

## Estrutura de pastas

```
controlefit/
├── index.php           ← Tela de login
├── logar.php           ← Processamento do login
├── logout.php          ← Logout
├── dashboard.php       ← Dashboard principal
├── conexao.php         ← Conexão com banco de dados
├── sessao.php          ← Verificação de sessão (guard)
├── banco.sql           ← Script SQL completo
├── composer.json       ← Dependências (Dompdf)
├── vendor/             ← Gerado pelo Composer
│
├── layout/
│   ├── header.php      ← Cabeçalho + sidebar compartilhado
│   └── footer.php      ← Rodapé compartilhado
│
├── aluno/
│   ├── index.php       ← Listagem + formulário
│   ├── inserir.php     ← Salvar novo aluno
│   ├── editar.php      ← Atualizar aluno
│   └── excluir.php     ← Deletar aluno
│
├── professor/
│   ├── index.php
│   ├── inserir.php
│   ├── editar.php
│   └── excluir.php
│
├── plano/
│   ├── index.php
│   ├── inserir.php
│   ├── editar.php
│   └── excluir.php
│
├── treino/
│   ├── index.php
│   ├── inserir.php
│   ├── editar.php
│   └── excluir.php
│
├── pagamento/
│   ├── index.php       ← Listagem com 3 filtros (nome, status, período)
│   ├── inserir.php
│   ├── editar.php
│   └── excluir.php
│
└── relatorio/
    ├── index.php       ← Pré-visualização com filtros
    └── gerar_pdf.php   ← Geração do PDF via Dompdf
```

---

## Funcionalidades

| Módulo        | Listar | Criar | Editar | Excluir | Filtros       |
|---------------|--------|-------|--------|---------|---------------|
| Alunos        | ✅     | ✅    | ✅     | ✅      | Nome          |
| Professores   | ✅     | ✅    | ✅     | ✅      | –             |
| Planos        | ✅     | ✅    | ✅     | ✅      | –             |
| Treinos       | ✅     | ✅    | ✅     | ✅      | –             |
| Pagamentos    | ✅     | ✅    | ✅     | ✅      | Nome/Status/Data |
| Relatório PDF | ✅     | –     | –      | –      | Aluno/Status/Período |

---

## Usuários do sistema
Nível `admin` tem acesso ao módulo de Usuários.  
Nível `recepcionista` e `professor` acessam os demais módulos.
