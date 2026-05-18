<?php
// Content data for the "Associarsi" page.
return [
    'title'              => 'Associati a JSBach.it',
    'intro'              => [
        'JSBach.it è estremamente onorato di poter ampliare la sua famiglia e di accogliere nuovi membri che amino e si interessino della musica di Johann Sebastian Bach.',
    ],
    'action_cards'       => [
        [
            'eyebrow' => 'Come associarsi',
            'text'    => 'Per associarsi a JSBach.it è necessario compilare il modulo soci ed effettuare il versamento della quota associativa secondo le modalità sotto illustrate.',
            'link'    => [
                'label' => 'Associati',
                'url'   => '/formulariosoci',
            ],
        ],
        [
            'eyebrow' => 'Regolamenti',
            'text'    => 'Prima di associarsi invitiamo a leggere lo Statuto e il Regolamento soci di JSBach.it, due documenti fondamentali per partecipare alla vita associativa.',
            'link'    => [
                'label' => 'Leggi',
                'url'   => '/regolamenti',
            ],
        ],
    ],
    'member_types_title' => 'Tipologie di socio',
    'member_types'       => [
        [
            'name'        => 'Socio studente',
            'description' => 'Socio regolarmente iscritto in una scuola di qualsiasi ordine e grado o in una università sino al compimento del trentesimo anno d\'età.',
        ],
        [
            'name'        => 'Socio ordinario',
            'description' => 'Tutti i soci (eccetto studenti under 30).',
        ],
        [
            'name'        => 'Istituzione',
            'description' => 'Istituti, biblioteche, associazioni, ed enti attivi in Italia e all\'estero.',
        ],
        [
            'name'        => 'Socio sostenitore',
            'description' => 'Socio che sostiene in maniera significativa le attività di JSBach.it.',
        ],
        [
            'name'        => 'Socio benefattore',
            'description' => '',
        ],
    ],
    'member_types_note'  => 'La posizione di "socio" dell\'associazione culturale JSBach.it ha validità per l\'anno solare in corso.',
    'fees'               => [
        'title'   => 'Quote associative per il 2026',
        'columns' => [
            'Tipologia socio',
            'Quota annuale',
            'Quota biennale',
            'Quota triennale',
        ],
        'rows'    => [
            [
                'label'  => 'Studente',
                'values' => [ '15 €', '***', '***' ],
            ],
            [
                'label'  => 'Ordinario',
                'values' => [ '35 €', '55 €', '80 €' ],
            ],
            [
                'label'  => 'Istituzione',
                'values' => [ '50 €', '90 €', '130 €' ],
            ],
            [
                'label'  => 'Sostenitore',
                'values' => [ '80 €', '***', '***' ],
            ],
            [
                'label'  => 'Benefattore',
                'values' => [ 'sopra 90€, offerta libera', '***', '***' ],
            ],
        ],
    ],
    'payments_title'     => 'Modalità di pagamento',
    'payments'           => [
        [
            'title'      => 'Paypal',
            'paragraphs' => [
                'Pagamento sicuro tramite <a href="https://paypal.me/jsbachit">Paypal</a>.',
            ],
            'button'     => [
                'label' => 'Acquista con PayPal',
                'url'   => 'https://paypal.me/jsbachit',
            ],
        ],
        [
            'title'      => 'Bonifico bancario',
            'paragraphs' => [
                'Versamento sul c/c bancario intestato ad "Associazione JSBach.it", presso Crédit Agricole Italia S.P.A., Torino.',
                '<strong>IBAN:</strong> IT 22 I 0623 0011 3000 0035 9494 77',
                '<strong>BIC/SWIFT:</strong> CRPPIT2P383',
            ],
        ],
    ],
];
