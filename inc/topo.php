<?php
// Espera $titulo_pagina e $pagina_atual ('inicio', 'sobre', 'curriculo', 'obras', 'contato').
// Opcionais (SEO): $descricao_pagina, $caminho_canonico, $imagem_pagina, $dados_estruturados.
// $caminho_canonico é o endereço da página sem o idioma (ex.: 'sobre.php'); o ?lang=en é acrescentado aqui.
$menu = array(
    'sobre'   => array(t('Sobre', 'About'), 'sobre.php'),
    'curriculo' => array(t('Currículo e Exposições', 'CV & Exhibitions'), 'curriculo.php'),
    'obras'   => array(t('Obras', 'Works'), 'obras.php'),
    'contato' => array(t('Contato', 'Contact'), 'contato.php'),
);
$titulo_completo = $pagina_atual === 'inicio'
    ? $config['nome'] . ' — ' . cfg('profissao')
    : $titulo_pagina . ' — ' . $config['nome'];

if (!isset($caminho_canonico)) {
    $caminho_canonico = '';
}
$seo_descricao = !empty($descricao_pagina) ? resumo($descricao_pagina) : resumo(cfg('descricao'));
$seo_url = url_absoluta(link_idioma($caminho_canonico));
$seo_url_pt = url_absoluta(link_idioma($caminho_canonico, 'pt'));
$seo_url_en = url_absoluta(link_idioma($caminho_canonico, 'en'));
if (empty($imagem_pagina)) {
    $retrato_seo = imagem_opcional('retrato');
    $imagem_pagina = $retrato_seo ? url_caminho($retrato_seo) : '';
}
$seo_imagem = $imagem_pagina ? url_absoluta($imagem_pagina) : '';
if (!isset($dados_estruturados)) {
    $dados_estruturados = array();
}

// Seletor de idioma: a mesma página no outro idioma
$caminho_idioma = $caminho_canonico === '' ? './' : $caminho_canonico;
$idiomas = array(
    'pt' => array('PT', 'Português', link_idioma($caminho_idioma, 'pt'), 'pt-BR'),
    'en' => array('EN', 'English', link_idioma($caminho_idioma, 'en'), 'en'),
);
?>
<!doctype html>
<html lang="<?php echo t('pt-BR', 'en') ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($titulo_completo) ?></title>
<meta name="description" content="<?php echo e($seo_descricao) ?>">
<link rel="canonical" href="<?php echo e($seo_url) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?php echo e($seo_url_pt) ?>">
<link rel="alternate" hreflang="en" href="<?php echo e($seo_url_en) ?>">
<link rel="alternate" hreflang="x-default" href="<?php echo e($seo_url_pt) ?>">
<meta name="author" content="<?php echo e($config['nome']) ?>">

<!-- Prévia ao compartilhar o link (WhatsApp, Facebook, LinkedIn, X...) -->
<meta property="og:type" content="website">
<meta property="og:locale" content="<?php echo t('pt_BR', 'en_US') ?>">
<meta property="og:locale:alternate" content="<?php echo t('en_US', 'pt_BR') ?>">
<meta property="og:site_name" content="<?php echo e($config['nome']) ?>">
<meta property="og:title" content="<?php echo e($titulo_completo) ?>">
<meta property="og:description" content="<?php echo e($seo_descricao) ?>">
<meta property="og:url" content="<?php echo e($seo_url) ?>">
<?php if ($seo_imagem): ?>
<meta property="og:image" content="<?php echo e($seo_imagem) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php else: ?>
<meta name="twitter:card" content="summary">
<?php endif; ?>

<?php foreach ($dados_estruturados as $bloco): ?>
<?php echo json_ld($bloco) ?>

<?php endforeach; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/estilo.css">
</head>
<body>
<a class="pular" href="#conteudo"><?php echo t('Pular para o conteúdo', 'Skip to content') ?></a>
<header class="topo">
  <a class="marca" href="<?php echo e(link_idioma('./')) ?>"><?php echo e($config['nome']) ?></a>
  <div class="navegacao">
    <nav aria-label="<?php echo t('Principal', 'Main') ?>" class="menu">
      <?php foreach ($menu as $chave => $item): ?>
        <a href="<?php echo e(link_idioma($item[1])) ?>"<?php echo $pagina_atual === $chave ? ' aria-current="page"' : '' ?>><?php echo $item[0] ?></a>
      <?php endforeach; ?>
    </nav>
    <nav aria-label="<?php echo t('Idioma', 'Language') ?>" class="idiomas">
      <?php foreach ($idiomas as $codigo => $item): ?>
        <a href="<?php echo e($item[2]) ?>" lang="<?php echo $item[3] ?>" hreflang="<?php echo $item[3] ?>" aria-label="<?php echo $item[1] ?>"<?php echo $idioma === $codigo ? ' aria-current="true"' : '' ?>><?php echo $item[0] ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main id="conteudo" class="conteudo">
