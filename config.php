<?php
// ============================================================
// CONFIGURAÇÃO DO SITE — edite apenas os valores entre aspas
// Os campos terminados em _en são a versão em inglês do campo de cima.
// Se um deles ficar vazio, o site em inglês mostra o texto em português.
// ============================================================
return array(
    // Nome que aparece no topo, no título das páginas e no rodapé
    'nome' => 'Ildeu Borges',

    // Linha curta que aparece na página inicial
    'linguagens' => 'Pintura · Desenho · Instalação',
    'linguagens_en' => 'Painting · Drawing · Installation',

    // --- Para o Google e para as redes sociais (SEO) ---

    // Endereço oficial do site, terminando com /. Deixe '' para o site descobrir sozinho.
    // Se mudar aqui (ex.: para usar o www), mude também o .htaccess e o robots.txt.
    'url_site' => 'http://ildeu.art.br/',

    // Aparece junto ao nome no título da página inicial (aba do navegador e resultado do Google)
    'profissao' => 'Artista plástico',
    'profissao_en' => 'Visual artist',

    // Resumo do site mostrado no Google e ao compartilhar o link (ideal: até 160 caracteres)
    'descricao' => 'Ildeu Borges, artista plástico de Brasília. Pinturas a óleo, acrílica e aquarela sobre a cidade, a figura humana, a arquitetura e a luz.',
    'descricao_en' => 'Ildeu Borges, visual artist from Brasília. Oil, acrylic and watercolor paintings of the city, the human figure, architecture and light.',

    // E-mail que recebe as mensagens do formulário de contato
    'email_contato' => 'ildeu@me.com',

    // E-mail de imprensa (deixe '' para não mostrar)
    'email_imprensa' => '',

    // Galerias que representam o artista (deixe array() para não mostrar)
    'galerias' => array(
        array('nome' => 'Uptime Gallery', 'cidade' => 'São Paulo, SP', 'cidade_en' => 'São Paulo, Brazil', 'email' => 'contato@uptimegallery.com'),
    ),

    // Link do Instagram (deixe '' para não mostrar)
    'instagram' => 'https://www.instagram.com/borgesildeu',
);
