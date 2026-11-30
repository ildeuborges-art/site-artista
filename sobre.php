<?php
require __DIR__ . '/inc/funcoes.php';

$titulo_pagina = t('Sobre', 'About');
$pagina_atual = 'sobre';

$retrato = imagem_opcional('retrato');           // imagens/retrato.jpg (opcional)
$tem_cv = is_file(__DIR__ . '/cv.pdf');           // cv.pdf na pasta principal (opcional)

// SEO: resumo que aparece no Google e ao compartilhar o link desta página
$titulo_pagina = t('Sobre o artista', 'About the artist');
$descricao_pagina = t(
    'Nascido em Brasília em 1971, Ildeu Borges pinta a vida urbana, a figura humana e a arquitetura modernista, com óleo, acrílica e aquarela.',
    'Born in Brasília in 1971, Ildeu Borges paints urban life, the human figure and modernist architecture in oil, acrylic and watercolor.'
);
$caminho_canonico = 'sobre.php';
$imagem_pagina = $retrato ? url_caminho($retrato) : '';
$artista = dados_artista();
$artista['birthPlace'] = array('@type' => 'Place', 'name' => t('Brasília, DF, Brasil', 'Brasília, DF, Brazil'));
$artista['knowsAbout'] = ingles()
    ? array('Oil painting', 'Acrylic painting', 'Watercolor', 'Pastel', 'Geometric abstraction', 'Op Art')
    : array('Pintura a óleo', 'Pintura acrílica', 'Aquarela', 'Pastel', 'Abstração geométrica', 'Op Art');
$dados_estruturados = array(
    array(
        '@type'      => 'ProfilePage',
        'url'        => url_absoluta(link_idioma('sobre.php')),
        'inLanguage' => t('pt-BR', 'en'),
        'mainEntity' => $artista,
    ),
);

require __DIR__ . '/inc/topo.php';
?>
<div class="sobre">
  <div class="sobre-foto">
    <?php if ($retrato): ?>
      <img src="<?php echo url_caminho($retrato) ?>" alt="<?php echo t('Retrato de ', 'Portrait of ') . e($config['nome']) ?>">
    <?php else: ?>
      <div class="espaco-foto">Coloque imagens/retrato.jpg</div>
    <?php endif; ?>
  </div>

  <div class="sobre-texto">
    <h1 class="titulo"><?php echo t('Sobre', 'About') ?></h1>

    <?php if (!ingles()): ?>
    <!-- Edite os parágrafos abaixo (versão em português) -->
  <p>Nascido em Brasília, em 1971, Ildeu Borges cresceu acompanhando os primeiros anos da capital federal. As grandes avenidas, os terrenos de terra avermelhada, a arquitetura moderna e os amplos espaços urbanos fizeram parte de sua experiência desde a infância. Essas referências seriam retomadas anos depois em sua pintura, especialmente na investigação das relações entre a figura humana, a arquitetura e a paisagem urbana.</p>

  <p>Seu interesse pelo desenho começou na infância, enquanto o contato com as artes visuais ganhou maior importância durante a adolescência, quando viveu em Caracas, na Venezuela. Nesse período, conheceu a produção de Jesús Rafael Soto e Carlos Cruz-Diez, artistas fundamentais da arte cinética, cujas investigações sobre cor, percepção e organização geométrica despertaram seu interesse pelas possibilidades da linguagem visual.</p>

  <p>De volta ao Brasil, em 1990, iniciou suas experiências com pintura a óleo, dedicando-se inicialmente a paisagens e retratos familiares. Paralelamente à graduação em Engenharia Elétrica pela Universidade de Brasília, concluída em 1996, frequentou o ateliê de Milton Ribeiro, artista formado pela Escola de Belas Artes do Rio de Janeiro que estudou com André Lhote, em Paris. Essa convivência contribuiu para sua formação em desenho, composição e teoria da cor, consolidando uma relação com a tradição pictórica e o conhecimento técnico da pintura.</p>

  <p>A partir de 2009, intensificou sua produção artística e passou a desenvolver uma pesquisa voltada à representação da vida urbana, tendo Brasília como uma de suas principais referências. A arquitetura modernista, os espaços públicos e as relações cotidianas entre as pessoas passaram a integrar composições nas quais a distribuição dos elementos, a escala e a incidência da luz recebem atenção particular.</p>

  <p>Sua pesquisa artística concentra-se na relação entre figura e espaço, considerando a proporção como um dos principais problemas da composição. Interessa-lhe compreender como a figura humana participa da organização visual, como sua escala modifica a percepção da arquitetura e de que maneira a luz, a cor e os limites do suporte interferem na construção da imagem. A luminosidade característica de Brasília, associada à altitude e ao clima seco, constitui uma referência importante para suas investigações pictóricas, especialmente no tratamento das superfícies, dos contrastes e das relações espaciais.</p>

  <p>O estudo dos procedimentos técnicos também integra sua pesquisa. Borges trabalha principalmente com óleo sobre tela, acrílica e aquarela, além de explorar o pastel, diferentes suportes e experiências relacionadas à abstração geométrica e à Op Art. O interesse pela história da pintura, pela composição e pelas possibilidades de cada material acompanha o desenvolvimento de sua produção, estabelecendo relações entre a observação do cotidiano e o conhecimento adquirido ao longo de sua formação.</p>

    <?php else: ?>
    <!-- English version: edit the paragraphs below -->
  <p>Born in Brasília in 1971, Ildeu Borges grew up alongside the early years of the federal capital. The wide avenues, the stretches of reddish earth, the modern architecture and the vast urban spaces were part of his experience from childhood. These references would return years later in his painting, especially in his investigation of the relationships between the human figure, architecture and the urban landscape.</p>

  <p>His interest in drawing began in childhood, and the visual arts gained greater importance during his adolescence, when he lived in Caracas, Venezuela. There he came to know the work of Jesús Rafael Soto and Carlos Cruz-Diez, key figures of kinetic art, whose investigations into color, perception and geometric organization awakened his interest in the possibilities of visual language.</p>

  <p>Back in Brazil in 1990, he began working in oil paint, devoting himself at first to landscapes and family portraits. While studying Electrical Engineering at the University of Brasília, where he graduated in 1996, he attended the studio of Milton Ribeiro, an artist trained at the School of Fine Arts in Rio de Janeiro who had studied with André Lhote in Paris. This experience shaped his training in drawing, composition and color theory, grounding him in the pictorial tradition and in the technical knowledge of painting.</p>

  <p>From 2009 onward, he intensified his artistic production and began a body of research focused on the representation of urban life, with Brasília as one of his main references. Modernist architecture, public spaces and everyday interactions between people became part of compositions in which the arrangement of elements, scale and the fall of light receive particular attention.</p>

  <p>His artistic research centers on the relationship between figure and space, treating proportion as one of the central problems of composition. He is interested in how the human figure takes part in the visual organization of the picture, how its scale changes the perception of architecture, and how light, color and the edges of the support shape the construction of the image. The distinctive luminosity of Brasília, tied to its altitude and dry climate, is an important reference for his pictorial investigations, especially in his treatment of surfaces, contrasts and spatial relationships.</p>

  <p>The study of technique is also part of his research. Borges works mainly in oil on canvas, acrylic and watercolor, and also explores pastel, different supports, and experiments related to geometric abstraction and Op Art. His interest in the history of painting, in composition and in the possibilities of each material runs through the development of his work, linking the observation of everyday life to the knowledge gained over the course of his training.</p>
    <?php endif; ?>

    <?php if (!empty($config['galerias'])): ?>
      <div class="bloco">
        <h2 class="rotulo"><?php echo t('Representação', 'Representation') ?></h2>
        <?php foreach ($config['galerias'] as $g): ?>
          <span><?php echo e($g['nome']) ?>, <?php echo e(cfg('cidade', $g)) ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($tem_cv): ?>
      <a class="link" href="cv.pdf" target="_blank" rel="noopener"><?php echo t('Baixar CV completo (PDF)', 'Download full CV (PDF)') ?></a>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/inc/rodape.php'; ?>
