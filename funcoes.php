<?php


    function verificaLogin($email, $senha) {
        if ($email == 'Renan' && $senha == '1234') {
            echo "Login bem-sucedido!";
            header("Location: painel.php");
            exit;
        } else {
            echo "Usuário ou senha incorretos, tente novamente.";
            header("Location: login.php?msg=erro");
        }
    }
?>
