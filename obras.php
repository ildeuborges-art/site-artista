<?php
require __DIR__ . '/inc/funcoes.php';

$titulo_pagina = t('Obras', 'Works');
$pagina_atual = 'obras';

$series = listar_series();

// Série escolhida no sub-menu. Só aceita nomes de pastas que existem;
// sem escolha (ou com um nome inválido), abre a primeira série.
$indice = 0;
if (isset($_GET['serie'])) {
    foreach ($series as $i => $s) {
        if ($s['pasta'] === $_GET['serie']) {
            $indice = $i;
            break;
        }
    }
}
$serie = $series ? $series[$indice] : null;

if ($serie) {
    $titulo_pagina = $serie['nome'] . ' — ' . t('Obras', 'Works');
    $legendas = legendas_idioma($serie['pasta']);
    $obras = array();
    foreach (listar_imagens($serie['pasta']) as $arquivo) {
        $obras[] = dados_obra($serie['pasta'], $arquivo, $legendas);
    }
    $descricao = ler_descricao($serie['pasta']);

    // SEO: cada série tem um endereço próprio, com descrição e imagem
    $caminho_canonico = 'obras.php?serie=' . rawurlencode($serie['pasta']);
    $descricao_pagina = $descricao !== ''
        ? $descricao
        : t('Série ' . $serie['nome'] . ', de ' . $config['nome'] . ': ' . count($obras) . ' obras.',
            $serie['nome'] . ', a series by ' . $config['nome'] . ': ' . count($obras) . ' works.');
    $imagem_pagina = $obras ? $obras[0]['url'] : '';

    $itens = array();
    foreach ($obras as $n => $obra) {
        $item = array(
            '@type'   => 'VisualArtwork',
            'name'    => $obra['titulo'],
            'image'   => url_absoluta($obra['url']),
            'creator' => array('@id' => url_base() . '#artista'),
            'artform' => t('Pintura', 'Painting'),
        );
        if (preg_match('/^\d{4}$/', $obra['ano'])) {
            $item['dateCreated'] = $obra['ano'];
        }
        if ($obra['tecnica'] !== '') {
            $item['artMedium'] = $obra['tecnica'];
        }
        if ($obra['largura_cm']) {
            $decimal = t(',', '.');
            $item['width']  = array('@type' => 'Distance', 'name' => str_replace('.', $decimal, $obra['largura_cm']) . ' cm');
            $item['height'] = array('@type' => 'Distance', 'name' => str_replace('.', $decimal, $obra['altura_cm']) . ' cm');
        }
        $itens[] = array('@type' => 'ListItem', 'position' => $n + 1, 'item' => $item);
    }
    $artista = dados_artista();
    $dados_estruturados = array(
        array(
            '@type'      => 'CollectionPage',
            'name'       => $serie['nome'],
            'url'        => url_absoluta(link_idioma($caminho_canonico)),
            'inLanguage' => t('pt-BR', 'en'),
            'description' => resumo($descricao_pagina, 300),
            'author'     => array('@id' => $artista['@id']),
            'mainEntity' => array('@type' => 'ItemList', 'numberOfItems' => count($itens), 'itemListElement' => $itens),
        ),
        $artista,
    );
} else {
    $caminho_canonico = 'obras.php';
}

require __DIR__ . '/inc/topo.php';
?>
<h1 class="titulo"><?php echo t('Obras', 'Works') ?></h1>

<?php if (!$series): ?>
  <p class="aviso"><?php echo t('Nenhuma série encontrada. Crie uma pasta dentro de <code>obras/</code> com o nome da série e coloque as imagens nela.', 'No series yet.') ?></p>
<?php else: ?>

  <nav aria-label="<?php echo t('Séries', 'Series') ?>" class="submenu">
    <?php foreach ($series as $i => $s): ?>
      <a href="<?php echo e(link_idioma('obras.php?serie=' . rawurlencode($s['pasta']))) ?>"<?php echo $i === $indice ? ' aria-current="page"' : '' ?>><?php echo e($s['nome']) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php if ($descricao !== ''): ?>
    <div class="serie-intro">
      <h2><?php echo e($serie['nome']) ?></h2>
      <?php foreach (preg_split('/(?:\r\n|\r|\n){2,}/', $descricao) as $paragrafo): ?>
        <p><?php echo nl2br(e($paragrafo)) ?></p>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <h2 class="oculto"><?php echo e($serie['nome']) ?></h2>
  <?php endif; ?>

  <?php if (!$obras): ?>
    <p class="aviso"><?php echo t('Esta série ainda não tem imagens.', 'This series has no images yet.') ?></p>
  <?php else: ?>
    <div class="obras">
      <?php foreach ($obras as $n => $obra): ?>
        <figure class="obra">
          <a href="<?php echo $obra['url'] ?>" target="_blank" rel="noopener" class="abrir-visor"
             <?php echo $obra['largura_cm'] ? 'data-largura-cm="' . $obra['largura_cm'] . '" data-altura-cm="' . $obra['altura_cm'] . '"' : '' ?>>
            <img src="<?php echo $obra['url'] ?>"
                 alt="<?php echo e($obra['titulo']) ?>"
                 <?php echo $obra['largura'] ? 'width="' . $obra['largura'] . '" height="' . $obra['altura'] . '"' : '' ?>
                 <?php echo $n > 0 ? 'loading="lazy"' : '' ?>
                 decoding="async">
          </a>
          <figcaption>
            <span><em><?php echo e($obra['titulo']) ?></em><?php echo $obra['ano'] ? ', ' . e($obra['ano']) : '' ?></span>
            <?php if ($obra['tecnica']): ?><span><?php echo e($obra['tecnica']) ?></span><?php endif; ?>
            <?php if ($obra['medidas']): ?><span><?php echo e($obra['medidas']) ?></span><?php endif; ?>
            <?php if ($obra['colecao']): ?><span class="secundario"><?php echo e($obra['colecao']) ?></span><?php endif; ?>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>

    <dialog class="visor" aria-label="<?php echo t('Visualização da obra', 'Artwork view') ?>">
      <div class="visor-barra">
        <button type="button" class="visor-anterior" aria-label="<?php echo t('Obra anterior', 'Previous work') ?>">←</button>
        <span class="visor-contador"></span>
        <button type="button" class="visor-proxima" aria-label="<?php echo t('Próxima obra', 'Next work') ?>">→</button>
        <button type="button" class="visor-fechar" aria-label="<?php echo t('Fechar', 'Close') ?>" autofocus><?php echo t('Fechar', 'Close') ?> ✕</button>
      </div>
      <figure class="visor-obra">
        <img class="visor-imagem" alt="">
        <figcaption class="visor-legenda"></figcaption>
      </figure>
      <section class="visor-parede" aria-label="<?php echo t('A obra em escala, numa parede', 'The work to scale, on a wall') ?>">
        <p class="rotulo"><?php echo t('Na parede', 'On the wall') ?></p>
        <div class="visor-cena"></div>
        <p class="visor-nota"><?php echo t('Simulação em escala aproximada, ao lado de uma pessoa de 1,70 m.', 'Approximate scale simulation, next to a person 1.70 m (5′7″) tall.') ?></p>
      </section>
    </dialog>
    <script src="assets/visor.js" defer></script>
  <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/inc/rodape.php'; ?>
