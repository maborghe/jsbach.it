<?php
/**
 * Homepage content.
 */

return [
    'title' => 'JSBach.it | Società Bachiana Italiana',

    'campaign' => [
        'image' => [
            'src' => '/wp-content/uploads/2026/08/home-hero.avif',
            'alt' => '300 anni di Clavier-Übung, 1726-2026',
        ],
        'cta' => [ 'label' => 'Esplora', 'url' => '/bach300/cu26' ],
    ],

    'intro' => [
        'title'    => 'JSBach.it',
        'subtitle' => 'Società Bachiana Italiana',
        'text'     => "è catalizzatrice di iniziative, risorse e progetti italiani su Johann Sebastian Bach.",
    ],

    'sections' => [
        [
            'theme'      => 'yellow',
            'blocks'     => [
                [
                    'heading' => 'Scopri le nostre interviste',
                    'body'    => [ "a musicisti e musicologi bachiani, come i <em>Caffè con JSBach.it</em> e <em>JSBach.it consiglia</em>" ],
                ],
            ],
            'links' => [
                [ 'label' => 'Caffè con JSBach.it', 'url' => '/caffe-con-bach' ],
                [ 'label' => 'JSBach.it consiglia', 'url' => '/jsbach-consiglia' ],
            ],
        ],
        [
            'theme'      => 'navy',
            'blocks'     => [
                [
                    'heading' => 'cerca concerti registrazioni e pubblicazioni italiane',
                    'body'    => [ "su Johann Sebastian Bach, all'interno del nostro database." ],
                ],
            ],
            'links' => [
                [ 'label' => 'Concerti', 'url' => '/concerti' ],
                [ 'label' => 'Registrazioni', 'url' => '/registrazioni' ],
                [ 'label' => 'Pubblicazioni', 'url' => '/bibliografia' ],
            ],
        ],
        [
            'theme'      => 'yellow',
            'decoration' => 'note',
            'eyebrow'    => 'Qui troverai inoltre…',
            'blocks'     => [
                [
                    'heading' => "guide all'ascolto, progetti didattici e convegni",
                    'body'    => [ 'sul Maestro tedesco organizzati nel Bel Paese.' ],
                ],
            ],
            'links' => [
                [ 'label' => 'Bach in sala', 'url' => '/insalaconjsbach' ],
                [ 'label' => 'Bach a scuola', 'url' => '/a-scuola-di-bach' ],
                [ 'label' => 'Convegni', 'url' => '/ricerca' ],
            ],
        ],
        [
            'theme'      => 'maroon',
            'blocks'     => [
                [
                    'heading' => 'Richiedi il patrocinio',
                    'body'    => [ 'per libri, progetti o registrazioni bachiane' ],
                ],
                [
                    'heading' => 'proponi collaborazioni',
                    'body'    => [ 'per realizzare concerti, progetti di divulgazione' ],
                ],
            ],
            'links' => [
                [ 'label' => 'Patrocinio', 'url' => '/patrocini' ],
                [ 'label' => 'Collaborazioni', 'url' => '/collaborazioni' ],
            ],
        ],
    ],

    'newsletter' => [
        'heading'    => 'Non perderti nemmeno una novità!',
        'text'       => 'Iscriviti alla nostra newsletter inserendo il tuo indirizzo email:',
        'cta'        => [ 'label' => 'Iscriviti', 'url' => '/newsletter' ],
    ],
];
