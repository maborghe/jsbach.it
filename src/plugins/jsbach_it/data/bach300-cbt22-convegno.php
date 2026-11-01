<?php
// Content data for the "Convegno CBT" Bach300 page.
$base = '/wp-content/uploads/bach300/cbt22/convegno/loghi/';

return [
    'title'    => 'Convegno CBT',
    'banner'   => [
        'src' => '/wp-content/uploads/bach300/cbt22/cbt22-banner.jpg',
        'src_mobile' => '/wp-content/uploads/bach300/cbt22/cbt22-banner-mobile.webp',
        'alt' => 'CBT 1722-2022: trecento anni del Clavicembalo ben temperato',
    ],
    'hero'     => [
        'title'    => 'CBT 300 anni dopo',
        'subtitle' => 'Torino, Biblioteca civica musicale “Andrea Della Corte”',
        'dates'    => '20 - 22 giugno 2022',
    ],
    'intro'    => <<<'HTML'
A tre secoli di distanza dalla redazione della prima serie di ventiquattro Preludi e fughe del <em>Clavicembalo ben temperato</em>, JSBach.it &ndash; Societ&agrave; Bachiana Italiana, insieme all&rsquo;Universit&agrave; degli Studi di Torino e alla Biblioteca civica musicale &ldquo;Andrea Della Corte&rdquo;, invitano la comunit&agrave; scientifica internazionale a riflettere su quest&rsquo;opera fondamentale.
</p><p>
Il convegno <em>Il Clavicembalo ben temperato 300 anni dopo</em> si terr&agrave; a Torino, nella bellissima villa de La Tesoriera, dal 20 al 22 giugno 2022.
HTML,
    'links'    => [
        [
            'label' => 'Call for papers',
            'note'  => 'Scadenza 31.03.2022',
            'url'   => '/bach300/cbt22/convegno/call-for-papers',
        ],
        [
            'label' => 'Programma',
            'url'   => '/bach300/cbt22/convegno/programma',
        ],
    ],
    'sections' => [
        [
            'title' => 'Comitato<br>scientifico',
            'html'  => <<<'HTML'
<p>Chiara Bertoglio (Facolt&agrave; Teologica dell&rsquo;Italia Settentrionale); Maria Borghesi (Conservatorio di musica &ldquo;A. Pedrollo&rdquo; di Vicenza); Raffaele Mellace (Universit&agrave; degli Studi di Genova); Matteo Messori (Conservatorio di Genova e Bergamo); Alberto Rizzuti (Universit&agrave; degli Studi di Torino)</p>
HTML,
        ],
        [
            'title' => 'Keynote',
            'html'  => <<<'HTML'
<p>Yo Tomita (Queen&rsquo;s University Belfast &ndash; UK)</p>
HTML,
        ],
    ],
    'partners' => [
        [
            'title' => 'Enti<br>organizzatori',
            'logos' => [
                [ 'src' => $base . 'societa.webp', 'alt' => 'JSBach.it – Società Bachiana Italiana', 'width' => 184, 'height' => 125 ],
                [ 'src' => $base . 'universita.webp', 'alt' => 'Università degli Studi di Torino', 'width' => 359, 'height' => 117 ],
                [ 'src' => $base . 'bct.webp', 'alt' => 'Biblioteca civica musicale “Andrea Della Corte”', 'width' => 194, 'height' => 131 ],
            ],
        ],
        [
            'title' => 'Media<br>partner',
            'logos' => [
                [ 'src' => $base . 'radio3.webp', 'alt' => 'Rai Radio 3', 'width' => 344, 'height' => 105 ],
            ],
        ],
        [
            'title' => 'Patrocini',
            'logos' => [
                [ 'src' => $base . 'unige.webp', 'alt' => 'Università degli Studi di Genova', 'width' => 163, 'height' => 139 ],
                [ 'src' => $base . 'bach-archiv.webp', 'alt' => 'Bach-Archiv Leipzig', 'width' => 292, 'height' => 139 ],
                [ 'src' => $base . 'universita.webp', 'alt' => 'Università degli Studi di Torino', 'width' => 359, 'height' => 117 ],
                [ 'src' => $base . 'stellasa.webp', 'alt' => 'Associazione culturale', 'width' => 140, 'height' => 171 ],
                [ 'src' => $base . 'sidm.webp', 'alt' => 'SIdM – Società Italiana di Musicologia', 'width' => 132, 'height' => 162 ],
            ],
        ],
    ],
];
