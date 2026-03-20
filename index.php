<?php include_once 'include/infos.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- SEO Dinâmico (Configurado no include/infos.php) -->
    <title><?php echo $site_config['nome_cliente'] . " | " . $site_config['segmento']; ?></title>
    <meta name="description" content="<?php echo $site_config['descricao_seo']; ?>">
    <meta name="keywords" content="<?php echo $site_config['keywords']; ?>">
    <meta name="theme-color" content="<?php echo $site_config['cor_tema']; ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo $site_config['favicon']; ?>">

    <!-- CSS Compilado -->
    <link rel="stylesheet" href="style/css/style.css">
    
    <!-- CDNS de bibliotecas externas -->
    <?php include_once 'include/cdns.php'; ?>
</head>
<body>

    <header>
        <!-- Inicie sua Navbar aqui -->
    </header>

    <main>
        <!-- 
            Dica de Uso dos Mixins no SASS:
            @include mobile { ... } para responsivo
            @include flex-center para centralizar
        -->

        <section id="inicio">
            <div class="container">
                <!-- Conteúdo da Hero -->
            </div>
        </section>

    </main>

    <footer>
        <!-- Inicie seu Footer aqui -->
    </footer>

    <!-- Scripts (AOS, Lightbox, etc configurados no include/infos.php) -->
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
