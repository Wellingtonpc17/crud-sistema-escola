<?php
require_once "config.php";

class UsuarioCurso
{

    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function vincular($usuario_id, $curso_id)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuarios_cursos VALUES (?,?)"
        );
        $stmt->execute([$usuario_id, $curso_id]);
    }

    public function cursosDoUsuario($usuario_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT c.* FROM cursos c
            JOIN usuarios_cursos uc ON c.id = uc.curso_id
            WHERE uc.usuario_id=?
        ");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}