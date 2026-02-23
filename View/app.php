<h1>Sistema Escola</h1>
<hr>

<h2>Criar Usuário</h2>
<form method="POST">
    Nome: <input name="nome">
    Email: <input name="email">
    <button name="criar_usuario">Salvar</button>
</form>

<hr>

<h2>Criar Curso</h2>
<form method="POST">
    Nome: <input name="nome">
    Descrição: <input name="descricao">
    <button name="criar_curso">Salvar</button>
</form>

<hr>

<h2>Vincular Usuário ao Curso</h2>
<form method="POST">
    Usuário:
    <select name="usuario_id">
        <?php foreach ($usuarios as $u): ?>
            <option value="<?= $u['id'] ?>"><?= $u['nome'] ?></option>
        <?php endforeach; ?>
    </select>

    Curso:
    <select name="curso_id">
        <?php foreach ($cursos as $c): ?>
            <option value="<?= $c['id'] ?>"><?= $c['nome'] ?></option>
        <?php endforeach; ?>
    </select>

    <button name="vincular">Vincular</button>
</form>

<hr>

<h2>Usuários</h2>
<?php foreach ($usuarios as $u): ?>
    <b><?= $u['nome'] ?></b> (<?= $u['email'] ?>)
    <a href="?del_usuario=<?= $u['id'] ?>">Excluir</a>
    <br>

    <?php
    $pivot = new UsuarioCurso();
    $cursosUsuario = $pivot->cursosDoUsuario($u['id']);
    foreach ($cursosUsuario as $cu) {
        echo "→ " . $cu['nome'] . "<br>";
    }
    ?>
    <br>
<?php endforeach; ?>

<hr>

<h2>Cursos</h2>
<?php foreach ($cursos as $c): ?>
    <?= $c['nome'] ?> - <?= $c['descricao'] ?>
    <a href="?del_curso=<?= $c['id'] ?>">Excluir</a>
    <br>
<?php endforeach; ?>