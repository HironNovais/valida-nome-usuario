<?php
    $nome = strtoupper(trim($_POST['nome']));
    $erro = 'S';
    
    $array = ['CREATE', 'SELECT', 'INSERT', 'UPDATE', 'DELETE', 'DROP', 'ALTER', 'TRUNCATE', 'EXEC', 'UNION', '--', ';', '/*', '*/', '@@', 'CHAR', 'NCHAR', 'VARCHAR', 'NVARCHAR', 'TEXT', 'NTEXT'];
    foreach($array as $valor) {
        if(stripos($nome, $valor) !== false) {
            $mensagem = "Entrada inválida detectada.";
            $erro = 'N';
            break;
        }
    }
    if($erro == 'S') {
        if(empty($nome)) {
            $mensagem = "Nome não informado!";
            $erro = 'N';
        }else if(strlen($nome) > 50) {
            $mensagem = "O nome não pode exceder 50 caracteres.";
            $erro = 'N';
        }else if(!preg_match("/^[a-zA-ZÀ-ÿ\s]+$/u", $nome)) {
            $mensagem = "O nome deve conter apenas letras e espaços.";
            $erro = 'N';
        }else if(strlen($nome) < 3) {
            $mensagem = "O nome deve ter pelo menos 3 caracteres.";
            $erro = 'N';
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <style>
        body {
            font-family: Arial;
            background: #eef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .resultado {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            width: 350px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        p {
            margin: 10px 0;
            font-size: 16px;
        }

        span {
            font-weight: bold;
        }
        button{
            margin-top: 10px;
                background: rgb(109, 109, 255);
                color: white;
                cursor: pointer;
                font-weight: bolder;
                width: 100%;
                color: white;
                display: flex;
                justify-content: center;
                border-radius: 5px;
                padding: 4px;
                height: 35px;
                align-items: center;   
                font-size: 16px;
                border: none;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
                transition: background 0.3s, color 0.3s;
                text-decoration: none;
        }
        button:hover{
            background: rgb(255,255,255);
            color: rgb(109, 109, 255);
            font-weight: bolder;
        }
        a:hover{
            color: rgb(109, 109, 255); 
        }

        a{ padding-left: 152px;
            padding-right: 152px;
            padding-top: 6px;
            padding-bottom: 6px;
            text-decoration: none;
            color: white;
        }
        </style>
    </head>

    <body>
        <?php if($erro == 'N') { ?>
            <div class="resultado">
                <h2 style="color: red;">Erro</h2>
                <p style="text-align: center;"><?php echo htmlspecialchars($mensagem); ?></p>
                <br><button ><a href="index.html">Voltar</a></button>
            </div>
        <?php } else { ?>
            <div class="resultado">
                <h2>Dados Recebidos</h2>
                <p><span>Nome: </span><?php echo htmlspecialchars($nome);?></p>
                <br><button><a href="index.html">Voltar</a></button>
            </div>
        <?php } ?>
    </body>
</html>