<?php
/**
 * CONFIGURAÇÕES GERAIS DO SITE
 */
$site_config = [
    'nome_cliente'    => 'Nome do Cliente',
    'segmento'        => 'Arquitetura e Interiores', // Ex: Psicologia, Advocacia
    'descricao_seo'   => 'Descrição curta para o Google (máx 160 caracteres).',
    'keywords'        => 'palavra-chave, outra-palavra, servico',
    'favicon'         => 'favicon.png',
    'cor_tema'        => '#7A8260', // Cor principal para a barra do navegador mobile
];

/**
 * CONTATOS E REDES SOCIAIS
 */
$contatos = [
    'whatsapp' => [
        'numero'   => '5511999999999',
        'mensagem' => 'Olá! Vi seu site e gostaria de mais informações.',
    ],
    'instagram' => 'https://instagram.com/seu-perfil',
    'facebook'  => 'https://facebook.com/seu-perfil',
    'email'     => 'contato@cliente.com.br',
    'endereco'  => 'Rua Exemplo, 123 - Cidade/UF',
];

/**
 * SERVIÇOS
 */
$servicos = [
    [
        'titulo' => 'Serviço 01',
        'imagem' => 'img/servicos/servico1.png',
        'desc'   => 'Descrição curta do serviço.',
    ],
    [
        'titulo' => 'Serviço 02',
        'imagem' => 'img/servicos/servico2.png',
        'desc'   => 'Descrição curta do serviço.',
    ],
];

/**
 * PLUGINS ATIVOS (Controle de carregamento de scripts)
 */
$plugins = [
    'aos'      => true, // Animate On Scroll
    'lightbox' => true, // Galeria de fotos
    'swiper'   => false, // Slider/Carrossel
];

/**
 * FUNÇÕES AUXILIARES
 */

// Gera link do WhatsApp
function getWhatsLink($contatos) {
    return "https://wa.me/" . $contatos['whatsapp']['numero'] . "?text=" . urlencode($contatos['whatsapp']['mensagem']);
}

// Busca fotos na galeria automaticamente
function getGaleria($diretorio = 'img/galeria/') {
    $fotos = glob($diretorio . "{*.jpg,*.jpeg,*.png,*.webp}", GLOB_BRACE);
    return $fotos ? $fotos : [];
}
?>
