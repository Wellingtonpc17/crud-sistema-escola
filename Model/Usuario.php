<?php
require_once "config.php";

class Usuario
{

    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function all()
    {
        return $this->pdo->query("SELECT * FROM usuarios")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($nome, $email)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuarios (nome,email) VALUES (?,?)"
        );
        $stmt->execute([$nome, $email]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id=?");
        $stmt->execute([$id]);
    }
}