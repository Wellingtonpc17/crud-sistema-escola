<?php
require_once "config.php";

class Curso
{

    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function all()
    {
        return $this->pdo->query("SELECT * FROM cursos")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($nome, $descricao)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO cursos (nome,descricao) VALUES (?,?)"
        );
        $stmt->execute([$nome, $descricao]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM cursos WHERE id=?");
        $stmt->execute([$id]);
    }
}