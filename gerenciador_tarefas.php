<?php
session_start();

// Botão de limpar tarefas
if (isset($_POST['limpar'])) {
    $_SESSION['tarefas'] = [];
    $_SESSION['status'] = [];
}

// Array das tarefas
if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = [];
    $_SESSION['status'] = [];
}

// Botão de adicionar tarefa
if (isset($_POST['nova_tarefa'])) {
    $nova = trim($_POST['nova_tarefa']);
    if ($nova !== "") {
        $_SESSION['tarefas'][] = $nova;
        $_SESSION['status'][] = false;
    }
}

// Botão de concluir tarefa
if (isset($_POST['concluir'])) {
    $indice = (int) $_POST['concluir'];
    if (isset($_SESSION['status'][$indice]) && $_SESSION['status'][$indice] === false) {
        $_SESSION['status'][$indice] = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Gerenciador de Tarefas</title>
</head>
<body>
  <h1>Gerenciador de Tarefas</h1>

  <div class="form">
    <form method="post">
        <input type="text" name="nova_tarefa" class="text" placeholder="Nova tarefa">
        <button type="submit">Adicionar</button>
    </form>
    <form method="post">
        <input type="hidden" name="limpar" value="1">
        <button type="submit">Limpar Lista</button>
    </form>
  </div>

  <div class="tarefas">
    <ul>
        <?php foreach ($_SESSION['tarefas'] as $i => $tarefa): ?>
            <li>
                <?php if ($_SESSION['status'][$i]): ?>
                    [Concluída] <?= htmlspecialchars($tarefa) ?>
                <?php else: ?>
                    <?= htmlspecialchars($tarefa) ?>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="concluir" value="<?= $i ?>">
                        <button type="submit" class="tButton">Concluir</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
  </div>
</body>
</html>