<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Eduardo Lázaro</title>
    <script src="https://kit.fontawesome.com/44147d9e89.js" crossorigin="anonymous"></script><!--icon-->
    <link rel="stylesheet" href="<?php echo INCLUDE_PATH; ?>estilo/style.css"/><!--css-->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300&display=swap" rel="stylesheet"><!--font-->
    <meta charset="UTF-8"><!--letra-->
    <meta name="description" content="Página pessoal de Eduardo Lázaro"><!--descricao-->
    <meta name="keywords" content="HTML, CSS, JavaScript"><!--palavra-chave-->
    <meta http-equiv="X-UA-Compatible" content="IE=edge"><!--compatibilidade-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"><!--escala-->
</head>
<body>
    <?php
        $url = isset($_GET['url']) ? $_GET['url'] : 'home';
        // Aceita só nomes simples de página (evita incluir arquivos fora de pages/).
        $url = preg_replace('/[^a-z0-9\-]/i', '', trim($url, '/'));
        if ($url === '') $url = 'home';
        switch ($url) {
            case 'depoimentos':
                echo '<target target="depoimentos" />';
                break;
             
            case 'servicos':
                echo '<target target="servicos" />';
                break;
        }
    ?>

    <header>
        <div class="center">
            <div class="logo left"><a href="<?php echo INCLUDE_PATH; ?>">Logomarca</a></div>
            <nav class="desktop right">
                <ul>
                    <li><a href="<?php echo INCLUDE_PATH; ?>">Home</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>depoimentos">Depoimentos</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>servicos">Serviço</a></li>
                </ul>
            </nav>
            <nav class="mobile right">
                <div class="botao-menu-mobile">
                <i class="fas fa-bars"></i>
                </div>
                <ul>
                    <li><a href="<?php echo INCLUDE_PATH; ?>">Home</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>depoimentos">Depoimentos</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>servicos">Serviço</a></li>
                </ul>
            </nav>
        <div class="clear"></div>
        </div><!--center-->
    </header>

    <?php
        if(file_exists('pages/'.$url.'.php')){
            include('pages/'.$url.'.php');
        }else{
            if($url != 'depoimentos' && $url != 'servicos'){
                $pagina404 = true;
                include('pages/404.php');
            }else{
                include('pages/home.php');
            }
        }
    ?>
    <footer>
        <div class="center">
            <p>Todos os direitos reservados - Eduardo Lázaro</p>
        </div><!--center-->
    </footer>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="<?php echo INCLUDE_PATH; ?>js/scripts.js"></script>
    <script src="<?php echo INCLUDE_PATH; ?>js/slider.js"></script>
</body>
</html>