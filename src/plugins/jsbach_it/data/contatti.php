<?php
// Content data for the "Contatti" page.
$base = '/wp-content/uploads/contatti/';

return [
    'title'      => 'Contatta JSBach.it',
    'diesis'     => [ 'src' => $base . 'diesis.webp', 'width' => 34, 'height' => 41 ],
    'write_us'   => [
        'heading' => 'Scrivici',
        'name'    => 'JSBach.it - Società Bachiana Italiana',
        'emails'  => [
            [ 'label' => null,                  'email' => 'info@jsbach.it' ],
            [ 'label' => 'Area Didattica',      'email' => 'didattica@jsbach.it' ],
            [ 'label' => 'Area Comunicazione',  'email' => 'comunicazione@jsbach.it' ],
            [ 'label' => 'Area Performance',    'email' => 'performance@jsbach.it' ],
            [ 'label' => 'Area Ricerca',        'email' => 'ricerca@jsbach.it' ],
            [ 'label' => 'Amministrazione',     'email' => 'amministrazione@jsbach.it' ],
            [ 'label' => 'Webmaster',           'email' => 'tech@jsbach.it' ],
        ],
        'disclaimer' => 'Si precisa che la Società Bachiana Italiana non organizza concerti né incisioni discografiche di alcun tipo.',
    ],
    'follow_us'  => [
        'heading' => 'Seguici',
        'links'   => [
            [ 'name' => 'Instagram', 'url' => 'https://www.instagram.com/jsbach.it/?hl=en',                          'icon' => $base . 'instagram.webp' ],
            [ 'name' => 'Facebook',  'url' => 'https://www.facebook.com/jsbach.it',                                  'icon' => $base . 'facebook.webp' ],
            [ 'name' => 'YouTube',   'url' => 'https://www.youtube.com/channel/UCM5T_--U_cSATZyNe_yOI3w/featured',   'icon' => $base . 'youtube.webp' ],
        ],
    ],
];
