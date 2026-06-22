# Avaliação Academia

Sistema web desenvolvido em PHP para consultar os alunos cadastrados em uma
academia e calcular o valor total previsto de cada contrato.

O projeto aplica conceitos introdutórios de desenvolvimento web, orientação a
objetos, conexão com banco de dados utilizando PDO e exibição dinâmica de dados
em uma tabela HTML.

## Funcionalidades

- Conexão com banco de dados MySQL usando PDO;
- consulta dos alunos cadastrados;
- criação de objetos da classe `Aluno` a partir dos dados do banco;
- cálculo do total do contrato com base na mensalidade e na quantidade de meses;
- formatação de valores no padrão monetário brasileiro;
- listagem dos alunos em uma tabela HTML responsiva.

## Tecnologias utilizadas

- PHP 7.4 ou superior;
- MySQL ou MariaDB;
- HTML5 e CSS3;
- PDO.

## Estrutura do projeto

```text
avaliacao_academia/
├── class/
│   └── Aluno.php
├── config/
│   └── conexao.php
├── academia.sql
├── helpers.php
├── index.php
├── listar_alunos.php
└── README.md
```

## Banco de dados

O arquivo [`academia.sql`](academia.sql) contém os comandos necessários para:

1. criar o banco de dados `academia`;
2. criar a tabela `alunos`;
3. inserir três alunos para teste.

### Estrutura da tabela

| Campo | Tipo | Regra |
|---|---|---|
| `codigo` | `INT` | Chave primária e auto incremento |
| `nome` | `VARCHAR(100)` | Obrigatório |
| `plano` | `VARCHAR(50)` | Obrigatório |
| `mensalidade` | `DECIMAL(10,2)` | Obrigatório |
| `meses` | `INT` | Obrigatório |

## Como executar

### 1. Clone o repositório

```bash
git clone https://github.com/Harryson3001/avaliacao_academia.git
cd avaliacao_academia
```

### 2. Crie o banco de dados

Importe o arquivo `academia.sql` pelo DBeaver, phpMyAdmin, MySQL Workbench ou
terminal:

```bash
mysql -u root -p < academia.sql
```

### 3. Configure a conexão

Se necessário, altere as credenciais em `config/conexao.php`:

```php
$host = 'localhost';
$banco = 'academia';
$usuario = 'root';
$senha = '';
```

### 4. Inicie o servidor

Você pode colocar o projeto na pasta pública do XAMPP, WampServer ou Laragon.
Também é possível usar o servidor embutido do PHP:

```bash
php -S localhost:8000
```

Depois, acesse:

```text
http://localhost:8000
```

O arquivo `index.php` redirecionará automaticamente para a página de listagem.

## Cálculo do contrato

O valor total é calculado pelo método `calcularTotalContrato()` da classe
`Aluno`:

```php
public function calcularTotalContrato(): float
{
    return $this->mensalidade * $this->meses;
}
```

Por exemplo, uma mensalidade de `R$ 120,00` durante 12 meses resulta em um
contrato de `R$ 1.440,00`.

## Autor

Desenvolvido por [Harryson3001](https://github.com/Harryson3001).
