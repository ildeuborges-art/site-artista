<?php
require __DIR__ . '/inc/funcoes.php';

$titulo_pagina = t('Contato', 'Contact');
$pagina_atual = 'contato';

// SEO
$descricao_pagina = t(
    'Contato com ' . $config['nome'] . ': aquisição de obras, projetos, convites e parcerias.',
    'Contact ' . $config['nome'] . ': artwork acquisitions, projects, invitations and partnerships.'
);
$caminho_canonico = 'contato.php';

$status = null;   // null | 'ok' | 'erro'
$campos = array('nome' => '', 'email' => '', 'mensagem' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $k => $_) {
        $campos[$k] = trim(isset($_POST[$k]) ? (string) $_POST[$k] : '');
    }
    $robo = !empty($_POST['site']); // campo invisível: se vier preenchido, é spam

    $valido = $campos['nome'] !== ''
        && filter_var($campos['email'], FILTER_VALIDATE_EMAIL)
        && $campos['mensagem'] !== ''
        && mb_strlen($campos['mensagem'], 'UTF-8') <= 5000;

    if ($robo) {
        $status = 'ok';
    } elseif ($valido) {
        $nome_limpo = str_replace(array("\r", "\n"), ' ', $campos['nome']);
        $assunto = '=?UTF-8?B?' . base64_encode('Mensagem pelo site' . t('', ' (em inglês)') . ' — ' . $nome_limpo) . '?=';
        $corpo = "Nome: {$nome_limpo}\nE-mail: {$campos['email']}\n\n{$campos['mensagem']}\n";
        $cabecalhos = array(
            'From: ' . $config['email_contato'],
            'Reply-To: ' . $campos['email'],
            'Content-Type: text/plain; charset=UTF-8',
        );
        $status = @mail($config['email_contato'], $assunto, $corpo, implode("\r\n", $cabecalhos)) ? 'ok' : 'erro';
        if ($status === 'ok') {
            $campos = array('nome' => '', 'email' => '', 'mensagem' => '');
        }
    } else {
        $status = 'erro';
    }
}

require __DIR__ . '/inc/topo.php';
?>
<h1 class="titulo"><?php echo t('Contato', 'Contact') ?></h1>

<div class="contatos">
  <?php if (!empty($config['galerias'])): ?>
    <div>
      <h2 class="rotulo"><?php echo t('Aquisições', 'Acquisitions') ?></h2>
      <?php foreach ($config['galerias'] as $g): ?>
        <span><?php echo e($g['nome']) ?>, <?php echo e(cfg('cidade', $g)) ?></span>
        <?php if (!empty($g['email'])): ?><a href="mailto:<?php echo e($g['email']) ?>"><?php echo e($g['email']) ?></a><?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <div>
    <h2 class="rotulo"><?php echo t('Ateliê', 'Studio') ?></h2>
    <span><?php echo t('Projetos, convites e parcerias', 'Projects, invitations and partnerships') ?></span>
    <a href="mailto:<?php echo e($config['email_contato']) ?>"><?php echo e($config['email_contato']) ?></a>
  </div>
  <?php if (!empty($config['email_imprensa'])): ?>
    <div>
      <h2 class="rotulo"><?php echo t('Imprensa', 'Press') ?></h2>
      <a href="mailto:<?php echo e($config['email_imprensa']) ?>"><?php echo e($config['email_imprensa']) ?></a>
    </div>
  <?php endif; ?>
</div>

<section class="formulario">
  <h2 class="rotulo"><?php echo t('Envie uma mensagem', 'Send a message') ?></h2>

  <?php if ($status === 'ok'): ?>
    <p class="retorno"><?php echo t('Obrigado. Sua mensagem foi enviada.', 'Thank you. Your message has been sent.') ?></p>
  <?php else: ?>
    <?php if ($status === 'erro'): ?>
      <p class="retorno erro" role="alert"><?php echo t('Não foi possível enviar. Confira os campos ou escreva para ', 'Your message could not be sent. Please check the fields or write to ') . e($config['email_contato']) ?>.</p>
    <?php endif; ?>
    <form method="post" action="<?php echo e(link_idioma('contato.php')) ?>">
      <div class="linha">
        <label><?php echo t('Nome', 'Name') ?> <input type="text" name="nome" required value="<?php echo e($campos['nome']) ?>"></label>
        <label><?php echo t('E-mail', 'Email') ?> <input type="email" name="email" required value="<?php echo e($campos['email']) ?>"></label>
      </div>
      <label><?php echo t('Mensagem', 'Message') ?> <textarea name="mensagem" rows="5" required maxlength="5000"><?php echo e($campos['mensagem']) ?></textarea></label>
      <label class="oculto" aria-hidden="true"><?php echo t('Não preencha', 'Leave blank') ?> <input type="text" name="site" tabindex="-1" autocomplete="off"></label>
      <button type="submit"><?php echo t('Enviar', 'Send') ?></button>
    </form>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/inc/rodape.php'; ?>
