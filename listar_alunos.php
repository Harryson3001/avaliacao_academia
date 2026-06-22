<?php

require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/class/Aluno.php';
require_once __DIR__ . '/helpers.php';

$sql = 'SELECT codigo, nome, plano, mensalidade, meses
        FROM alunos
        ORDER BY codigo DESC';

$stmt = $pdo->query($sql);
$alunos = [];

while ($linha = $stmt->fetch()) {
    $alunos[] = new Aluno(
        $linha['nome'],
        $linha['plano'],
        (float) $linha['mensalidade'],
        (int) $linha['meses'],
        (int) $linha['codigo']
    );
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos da Academia</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #f3f4f6;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .container {
            width: min(1100px, 100%);
            margin: 0 auto;
            padding: 28px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin: 0 0 24px;
            color: #166534;
        }

        .tabela-responsiva {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #166534;
            color: #ffffff;
        }

        tbody tr:hover {
            background: #f0fdf4;
        }

        .vazio {
            padding: 24px;
            text-align: center;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Alunos cadastrados</h1>

        <div class="tabela-responsiva">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nome</th>
                        <th>Plano</th>
                        <th>Mensalidade</th>
                        <th>Meses</th>
                        <th>Total do contrato</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($alunos) === 0): ?>
                        <tr>
                            <td class="vazio" colspan="6">Nenhum aluno cadastrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($alunos as $aluno): ?>
                            <tr>
                                <td><?= $aluno->getCodigo() ?></td>
                                <td><?= htmlspecialchars($aluno->getNome(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($aluno->getPlano(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= formatarMoeda($aluno->getMensalidade()) ?></td>
                                <td><?= $aluno->getMeses() ?></td>
                                <td><?= formatarMoeda($aluno->calcularTotalContrato()) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
