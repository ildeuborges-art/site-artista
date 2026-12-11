<?php
require __DIR__ . '/inc/funcoes.php';

$titulo_pagina = t('Currículo e Exposições', 'CV & Exhibitions');
$pagina_atual = 'curriculo';

// SEO
$descricao_pagina = t(
    'Exposições individuais e coletivas e prêmios de Ildeu Borges, de 1992 a 2025, em Brasília: Museu da República, Museu dos Correios, Espaço Cultural do STJ, Pátio Galeria de Arte e outras.',
    'Solo and group exhibitions and awards of Ildeu Borges, from 1992 to 2025, in Brasília: Museu da República, Museu dos Correios, STJ Cultural Space, Pátio Galeria de Arte and others.'
);
$caminho_canonico = 'curriculo.php';

// Exposições, da mais recente para a mais antiga.
// Cada linha: ano, texto em português, texto em inglês.
// Para incluir uma exposição, copie uma linha e ajuste os textos.
$exposicoes = array(
    array('2025', 'Exposição coletiva “Cores do Brasil”, Pátio Galeria de Arte, julho',
                  'Group exhibition “Cores do Brasil”, Pátio Galeria de Arte, July'),
    array('2024', 'Exposição coletiva “Prêmio Bossy de Arte Viva”, Pátio Galeria de Arte, dezembro',
                  'Group exhibition “Prêmio Bossy de Arte Viva”, Pátio Galeria de Arte, December'),
    array('2023', 'Exposição coletiva “Abre Alas”, Pátio Galeria de Arte, março',
                  'Group exhibition “Abre Alas”, Pátio Galeria de Arte, March'),
    array('2022', 'Exposição coletiva “Renascimento”, Pátio Galeria de Arte, setembro',
                  'Group exhibition “Renascimento”, Pátio Galeria de Arte, September'),
    array('2018', 'Exposição “Cotidiano 2”, com o artista Felipe Salsano, Espaço Cultural do STJ',
                  'Exhibition “Cotidiano 2”, with artist Felipe Salsano, STJ Cultural Space (Superior Court of Justice)'),
    array('2017', 'Exposição “Cotidiano”, com o artista Felipe Salsano, Museu dos Correios',
                  'Exhibition “Cotidiano”, with artist Felipe Salsano, Museu dos Correios (Postal Museum)'),
    array('2017', 'Exposição coletiva “Poéticas de Brasília”, galeria Arte em Pauta, Shopping Liberty Mall, Brasília',
                  'Group exhibition “Poéticas de Brasília”, Arte em Pauta gallery, Liberty Mall, Brasília'),
    array('2014, 2015', 'Exposição coletiva, Galeria da Casa Cor Brasília',
                        'Group exhibition, Casa Cor Brasília Gallery'),
    array('2014', 'Exposição coletiva, Galeria Morar Mais Brasília',
                  'Group exhibition, Morar Mais Brasília Gallery'),
    array('2012', 'Exposição coletiva, Mercado Arte Foto',
                  'Group exhibition, Mercado Arte Foto'),
    array('2012', 'Mostra “Novas Linguagens”, Galeria Referência, Brasília, novembro',
                  'Exhibition “Novas Linguagens”, Galeria Referência, Brasília, November'),
    array('2012', 'Mostra “Diálogo da Resistência”, Museu da República, janeiro e fevereiro',
                  'Exhibition “Diálogo da Resistência”, Museu da República, January and February'),
    array('2011', 'X Prêmio de Arte Contemporânea: dois quadros selecionados para a mostra realizada no Iate Clube de Brasília, em setembro, e no Museu da República, de outubro a dezembro',
                  '10th Contemporary Art Prize: two paintings selected for the exhibition held at Iate Clube de Brasília in September and at Museu da República from October to December'),
    array('2011', 'Mostra anual da ACAV (Associação Candanga de Artes Visuais), Clube Naval de Brasília',
                  'Annual exhibition of ACAV (Associação Candanga de Artes Visuais), Clube Naval de Brasília'),
    array('2011', 'Exposição “Brasília Noite e Dia”, promovida pela ACAV, Salão Branco do Palácio do Buriti',
                  'Exhibition “Brasília Noite e Dia”, organized by ACAV, Salão Branco, Palácio do Buriti'),
    array('2011', 'Exposição em comemoração aos 51 anos de Brasília, na inauguração do Salão Branco do Palácio do Buriti',
                  'Exhibition celebrating Brasília’s 51st anniversary, at the opening of the Salão Branco, Palácio do Buriti'),
    array('2011', 'Exposição “Telas ao Vento”, artistas da ACAV, Iate Clube de Brasília',
                  'Exhibition “Telas ao Vento”, ACAV artists, Iate Clube de Brasília'),
    array('2010', 'Exposição “Brasília Noite e Dia”, promovida pela ACAV, Centro Cultural da Caixa Econômica Federal',
                  'Exhibition “Brasília Noite e Dia”, organized by ACAV, Caixa Econômica Federal Cultural Center'),
    array('2010', 'Casa das Artes, em comemoração aos 50 anos de Brasília',
                  'Casa das Artes, celebrating Brasília’s 50th anniversary'),
    array('1992, 1993', 'Ministério da Marinha',
                        'Brazilian Ministry of the Navy'),
);

// Prêmios e distinções
$premios = array(
    array('2011', 'X Prêmio de Arte Contemporânea — dois quadros selecionados',
                  '10th Contemporary Art Prize — two paintings selected'),
    array('2010', 'Menção honrosa, Casa das Artes (50 anos de Brasília)',
                  'Honorable mention, Casa das Artes (Brasília’s 50th anniversary)'),
    array('1992', 'Menção honrosa, Ministério da Marinha',
                  'Honorable mention, Brazilian Ministry of the Navy'),
);

/** Agrupa as linhas pelo ano (primeira coluna), mantendo a ordem. */
function agrupar_por_ano($linhas)
{
    $grupos = array();
    foreach ($linhas as $l) {
        $grupos[$l[0]][] = t($l[1], $l[2]);
    }
    return $grupos;
}

$dados_estruturados = array(
    array(
        '@type'      => 'ProfilePage',
        'url'        => url_absoluta(link_idioma('curriculo.php')),
        'inLanguage' => t('pt-BR', 'en'),
        'mainEntity' => dados_artista(),
    ),
);

require __DIR__ . '/inc/topo.php';
?>
<div class="curriculo">
  <h1 class="titulo"><?php echo t('Currículo e Exposições', 'CV & Exhibitions') ?></h1>

  <section class="cv-secao" aria-labelledby="cv-exposicoes">
    <h2 class="rotulo" id="cv-exposicoes"><?php echo t('Exposições', 'Exhibitions') ?></h2>
    <dl class="cv-lista">
      <?php foreach (agrupar_por_ano($exposicoes) as $ano => $itens): ?>
        <div class="cv-item">
          <dt><?php echo e($ano) ?></dt>
          <?php foreach ($itens as $item): ?>
            <dd><?php echo e($item) ?></dd>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </dl>
  </section>

  <section class="cv-secao" aria-labelledby="cv-premios">
    <h2 class="rotulo" id="cv-premios"><?php echo t('Prêmios e distinções', 'Awards and honors') ?></h2>
    <dl class="cv-lista">
      <?php foreach (agrupar_por_ano($premios) as $ano => $itens): ?>
        <div class="cv-item">
          <dt><?php echo e($ano) ?></dt>
          <?php foreach ($itens as $item): ?>
            <dd><?php echo e($item) ?></dd>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </dl>
  </section>

  <?php if (is_file(__DIR__ . '/cv.pdf')): ?>
    <a class="link" href="cv.pdf" target="_blank" rel="noopener"><?php echo t('Baixar CV completo (PDF)', 'Download full CV (PDF)') ?></a>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/inc/rodape.php'; ?>
