</main>
<footer class="rodape">
  <span>© <?php echo date('Y') ?> <?php echo e($config['nome']) ?>. <?php echo t('Todos os direitos reservados.', 'All rights reserved.') ?></span>
  <?php if (!empty($config['instagram'])): ?>
    <a href="<?php echo e($config['instagram']) ?>" rel="noopener" target="_blank">Instagram</a>
  <?php endif; ?>
</footer>
</body>
</html>
