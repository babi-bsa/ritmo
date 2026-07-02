<?php
declare(strict_types=1);
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: home.php");
    exit();
}
require_once "conexao.php";
require_once __DIR__ . "/includes/tabela_cronograma.php";

$usuarioId = (int)$_SESSION['usuario_id'];
$cronogramaId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($cronogramaId <= 0) {
    die("Cronograma inválido.");
}

$stmt = $conn->prepare("
SELECT *
FROM cronogramas
WHERE id = ?
AND usuario_id = ?
");
$stmt->bind_param("ii", $cronogramaId, $usuarioId);
$stmt->execute();
$cronograma = $stmt->get_result()->fetch_assoc();
if (!$cronograma) {
    die("Cronograma não encontrado.");
}

/* Busca todos os blocos */
$stmt = $conn->prepare("
SELECT *
FROM cronograma_blocos
WHERE cronograma_id = ?
");
$stmt->bind_param("i", $cronogramaId);
$stmt->execute();
$resultado = $stmt->get_result();

/* Indexa os blocos */
$porChave = [];
while ($bloco = $resultado->fetch_assoc()) {
    $inicioFormatado = substr($bloco['inicio'], 0, 5);
    $fimFormatado = substr($bloco['fim'], 0, 5);

    $porChave[$bloco['dia'] . '|' . $inicioFormatado] = [
        'inicio' => $inicioFormatado,
        'fim'    => $fimFormatado,
        'nome'   => $bloco['materia'],
        'nivel'  => $bloco['dificuldade'],
    ];
}

/* Dias do cronograma */
$dias = json_decode($cronograma['dias'], true);
$labelDias = [
    'seg' => 'Seg',
    'ter' => 'Ter',
    'qua' => 'Qua',
    'qui' => 'Qui',
    'sex' => 'Sex',
    'sab' => 'Sáb',
    'dom' => 'Dom'
];

/* Gera todas as linhas de horário */
$linhas = [];
$cursor = DateTime::createFromFormat('H:i:s', $cronograma['horario_inicio'])
    ?: DateTime::createFromFormat('H:i', $cronograma['horario_inicio']);
$fim = DateTime::createFromFormat('H:i:s', $cronograma['horario_fim'])
    ?: DateTime::createFromFormat('H:i', $cronograma['horario_fim']);

if (!$cursor || !$fim) {
    die('Horário do cronograma inválido.');
}

$horarioInicioFormatado = $cursor->format('H:i');
$horarioFimFormatado = $fim->format('H:i');

while ($cursor < $fim) {
    $inicio = clone $cursor;
    $cursor->modify("+{$cronograma['bloco_min']} minutes");
    $linhas[] = [
        'inicio' => $inicio->format('H:i'),
        'fim'    => $cursor->format('H:i')
    ];
}

$mensagemDia = [
    'seg' => 'Segunda-feira: Vamos começar a semana com tudo!',
    'ter' => 'Terça-feira: Continue firme nos estudos!',
    'qua' => 'Quarta-feira: Já estamos no meio da semana!',
    'qui' => 'Quinta-feira: A semana está quase acabando!',
    'sex' => 'Sexta-feira: Dia de revisar tudo que estudou!',
    'sab' => 'Sábado: Ótimo dia para sessões mais longas!',
    'dom' => 'Domingo: Revisão e descanso!',
];
$hoje = $dias[(int)(new DateTime())->format('N') - 1] ?? null;
$motivacao = $hoje ? ($mensagemDia[$hoje] ?? '') : '';

$saidaCronograma = renderizarTabelaCronograma(
    $dias,
    $linhas,
    $porChave,
    $labelDias,
    $cronograma['nome'],
    (int)$cronograma['horas'],
    (int)$cronograma['bloco_min'],
    $horarioInicioFormatado,
    $horarioFimFormatado,
    '',
    [],
    []
);
?>
<?php include "includes/header.php"; ?>
<main class="container">
    <h1 class="titulo-pagina">
        <?= htmlspecialchars($cronograma['nome']) ?>
    </h1>
    <p><strong>Horas:</strong> <?= $cronograma['horas'] ?>h</p>
    <p><strong>Blocos:</strong> <?= $cronograma['bloco_min'] ?> minutos</p>
    <p>
        <strong>Horário:</strong>
        <?= htmlspecialchars($horarioInicioFormatado) ?>
        às
        <?= htmlspecialchars($horarioFimFormatado) ?>
    </p>
    <?= $saidaCronograma ?>
    <p style="margin-top:30px;">
        <a href="estudante.php" class="btn btn-azul">← Voltar</a>
    </p>
</main>
<?php include "includes/footer.php"; ?>