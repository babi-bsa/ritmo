<?php
declare(strict_types=1);

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: home.php");
    exit();
}

require_once "conexao.php";

$usuarioId = (int) $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT
        id,
        nome,
        horas,
        bloco_min,
        horario_inicio,
        horario_fim,
        created_at
    FROM cronogramas
    WHERE usuario_id = ?
    ORDER BY created_at DESC
");

$stmt->bind_param("i", $usuarioId);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Área do Estudante</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cronograma.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="container">

    <h1 class="titulo-pagina">Meus Cronogramas</h1>

    <div style="margin-bottom:25px;">
        <a href="cronograma.php" class="btn btn-azul">
            + Criar Novo Cronograma
        </a>
    </div>

    <div class="grid-cronogramas">

        <?php if ($resultado->num_rows > 0): ?>

            <?php while ($cronograma = $resultado->fetch_assoc()): ?>

                <div class="card-cronograma">

                    <h2><?= htmlspecialchars($cronograma['nome']) ?></h2>

                    <p><strong>Horas:</strong> <?= $cronograma['horas'] ?>h/semana</p>

                    <p><strong>Bloco:</strong> <?= $cronograma['bloco_min'] ?> minutos</p>

                    <p>
                        <strong>Horário:</strong>
                        <?= substr($cronograma['horario_inicio'], 0, 5) ?>
                        às
                        <?= substr($cronograma['horario_fim'], 0, 5) ?>
                    </p>

                    <div class="acoes-cronograma">

                        <a href="visualizar.php?id=<?= $cronograma['id'] ?>" class="btn btn-verde">
                            Visualizar
                        </a>

                        <a href="excluir.php?id=<?= $cronograma['id'] ?>"
                           class="btn btn-vermelho"
                           onclick="return confirm('Deseja realmente excluir este cronograma?')">
                            Excluir
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Você ainda não possui cronogramas cadastrados.</p>

        <?php endif; ?>

    </div>

</main>

<?php include "includes/footer.php"; ?>

</body>
</html>