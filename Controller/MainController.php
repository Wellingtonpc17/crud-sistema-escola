<?php

require_once "Model/Usuario.php";
require_once "Model/Curso.php";
require_once "Model/UsuarioCurso.php";

class MainController
{

    public function handle()
    {

        $usuarioModel = new Usuario();
        $cursoModel = new Curso();
        $pivotModel = new UsuarioCurso();

        if ($_POST) {

            if (isset($_POST['criar_usuario'])) {
                $usuarioModel->create($_POST['nome'], $_POST['email']);
            }

            if (isset($_POST['criar_curso'])) {
                $cursoModel->create($_POST['nome'], $_POST['descricao']);
            }

            if (isset($_POST['vincular'])) {
                $pivotModel->vincular($_POST['usuario_id'], $_POST['curso_id']);
            }
        }

        if (isset($_GET['del_usuario'])) {
            $usuarioModel->delete($_GET['del_usuario']);
        }

        if (isset($_GET['del_curso'])) {
            $cursoModel->delete($_GET['del_curso']);
        }

        $usuarios = $usuarioModel->all();
        $cursos = $cursoModel->all();

        require "View/app.php";
    }
}