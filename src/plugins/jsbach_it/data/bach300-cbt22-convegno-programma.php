<?php
// Content data for the "Convegno CBT / Programma" Bach300 page.
// Bilingual strings are [ italian, english ]; the template renders "it | en".
$convegno = require __DIR__ . '/bach300-cbt22-convegno.php';
$base     = '/wp-content/uploads/bach300/cbt22/convegno/';

return [
    'title'  => 'Programma',
    'banner' => $convegno['banner'],
    'hero'   => [
        'title'    => 'CBT 300 anni dopo',
        'subtitle' => 'Torino, Biblioteca civica musicale “Andrea Della Corte”',
        'dates'    => '20 - 22 giugno 2022 | 20-22 June 2022',
    ],
    'lead'   => 'Programma | Programme',
    'pdf'    => [
        'label' => 'Scarica il PDF',
        'url'   => $base . 'programma.pdf',
    ],
    'days'   => [
        [
            'date'  => [ 'Lunedì 20 giugno', 'Monday, June 20th' ],
            'venue' => 'Collegio San Giuseppe (via S. Francesco da Paola, 23 – Torino)',
            'items' => [
                [
                    'time'  => '21.00',
                    'title' => [ 'Concerto', 'Concert' ],
                    'talks' => [
                        [
                            'title' => [ '“Eine Mannigfaltigkeit in den Schattierungen des Tons”. Passeggiata nel Clavicordo ben temperato', 'Walking across the Well-Tempered Clavichord' ],
                            'lines' => [
                                [ 'Clavicordo', 'Clavichord' ],
                                'Matteo Messori',
                                [ 'in collaborazione con Accademia Maghini di Torino', 'in collaboration with Accademia Maghini di Torino' ],
                            ],
                            'link'  => [
                                'label' => [ 'Note di sala (PDF)', 'Programme (PDF)' ],
                                'url'   => $base . 'note-di-sala.pdf',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'date'  => [ 'Martedì 21 giugno', 'Tuesday, June 21st' ],
            'venue' => 'Villa La Tesoriera (corso Francia 186, Torino)',
            'items' => [
                [ 'time' => '09.00', 'title' => [ 'Registrazione', 'Registration' ] ],
                [ 'time' => '09.30', 'title' => [ 'Saluti istituzionali', 'Welcome' ] ],
                [
                    'time'  => '10.00',
                    'title' => [ 'Radici del CBT', 'At the Roots of the WTC' ],
                    'chair' => 'Alberto Rizzuti (Università di Torino)',
                    'talks' => [
                        [
                            'speaker' => 'Tomasz Górny (University of Warsaw)',
                            'title'   => [ 'Copia sconosciuta del CBT I – report preliminare', 'Unknown Copy of WTC I – A preliminary Report' ],
                        ],
                        [
                            'speaker' => 'Joris Potvlieghe (Independent scholar)',
                            'title'   => [ 'J.S. Bach e il clavicordo libero', 'J. S. Bach and the Unfretted Clavichord' ],
                        ],
                    ],
                ],
                [
                    'time'  => '11.30',
                    'title' => [ 'Pianisti e CBT', 'Pianists and the WTC' ],
                    'chair' => 'Maria Borghesi (Conservatorio “A. Pedrollo” di Vicenza)',
                    'talks' => [
                        [
                            'speaker' => 'Lorenzo Ancillotti (Conservatorio “L. Canepa” di Sassari)',
                            'title'   => [ 'Il Pianoforte ben temperato di Ferruccio Busoni', 'Ferruccio Busoni’s Well-Tempered Piano' ],
                        ],
                        [
                            'speaker' => 'Chiara Bertoglio (Conservatorio “G. Cantelli” di Novara)',
                            'title'   => [ 'Il Clavicembalo oltre il Clavicembalo: ricezione creativa in Italia', 'The WTC beyond the WTC: Creative Reception in Italy – lecture recital' ],
                        ],
                    ],
                ],
                [
                    'time'  => '13.00',
                    'title' => [ 'pausa pranzo', 'lunch' ],
                    'venue' => '“Antica Trattoria del Sole” (via Bardonecchia 100/C, Torino)',
                ],
                [
                    'time'  => '15.00',
                    'title' => [ 'Keynote speech', 'Lectio Magistralis' ],
                    'talks' => [
                        [
                            'speaker' => 'Yo Tomita (Queen’s University Belfast)',
                            'title'   => [ 'Studi sulle fonti come fonte d’ispirazione: cosa possono imparare i musicisti dagli autografi di Bach?', 'Source Studies as Source of Inspiration: What can Performers learn from Bach’s Autograph Manuscripts?' ],
                        ],
                    ],
                ],
                [
                    'time'  => '16.15',
                    'title' => [ 'Analizzare il CBT', 'Analyzing the WTC' ],
                    'chair' => 'Raffaele Mellace (Università di Genova)',
                    'talks' => [
                        [
                            'speaker' => 'Timothy Albrecht (Emory University Professor of Music)',
                            'title'   => [ 'Esplorare la magia del CBT di Bach', 'Exploring the Magic in Bach’s Well-Tempered Clavier – lecture recital' ],
                        ],
                        [
                            'speaker' => 'Mauro Mastropasqua (Università di Bologna)',
                            'title'   => [ 'Come considerava Bach gli accordi di settima diminuita?', 'How did Bach really consider diminished-seventh chords?' ],
                        ],
                    ],
                ],
                [
                    'time'  => '20.00',
                    'title' => [ 'Cena sociale', 'Gala Dinner' ],
                    'venue' => '“L’Osteria Nuova” (via XX settembre 2M, Torino)',
                ],
            ],
        ],
        [
            'date'  => [ 'Mercoledì 22 giugno', 'Wednesday, June 22nd' ],
            'venue' => 'Villa La Tesoriera (corso Francia 186, Torino)',
            'items' => [
                [
                    'time'  => '09.00',
                    'title' => [ 'Bach e il temperamento', 'Bach’s Temperament' ],
                    'chair' => 'Raffaele Mellace (Università di Genova)',
                    'talks' => [
                        [
                            'speaker' => 'Fabio Rizza (IISS “Piero Calamandrei”, Torino)',
                            'title'   => [ 'Liuti e chitarre ben temperate', 'Well-Tempered Lutes and Guitars' ],
                        ],
                        [
                            'speaker' => 'Graziano Interbartolo (Associazione Musicale Antichi Organi Italiani) | Stefano A. E. Leoni (Conservatorio di Torino)',
                            'title'   => [ 'Johann Sebastian Bach e il temperamento: darsi del tu con il suono', 'Johann Sebastian Bach and the Temperamento – lecture recital' ],
                        ],
                    ],
                ],
                [ 'time' => '10.00', 'title' => [ 'Pausa caffè', 'Coffee break' ] ],
                [
                    'time'  => '11.00',
                    'title' => [ 'Ricezione internazionale del CBT', 'International Reception of WTC' ],
                    'chair' => 'Yo Tomita (Queen’s University)',
                    'talks' => [
                        [
                            'speaker' => 'Thomas Cressy (Cornell University)',
                            'title'   => [ 'Heikinritsu: Una storia della ricezione del CBT in Giappone', 'Heikinritsu: A Reception History of the WTC in Japan' ],
                        ],
                        [
                            'speaker' => 'Maria Borghesi (Conservatorio “A. Pedrollo” di Vicenza)',
                            'title'   => [ 'Il CBT nella pubblicità', 'WTC in Commercial Advertisements' ],
                        ],
                        [
                            'speaker' => 'Olga Gero (Independent scholar)',
                            'title'   => [ 'Il significato della musica di Bach in “Tale of tales” di Yuri Norstein', 'Meaning of Bach’s Music in “Tale of tales” by Yuri Norstein' ],
                        ],
                    ],
                ],
                [
                    'time'  => '12.30',
                    'title' => [ 'pausa pranzo', 'lunch' ],
                    'venue' => '“Antica Trattoria del Sole” (via Bardonecchia 100/C, Torino)',
                ],
                [
                    'time'  => '14.00',
                    'title' => [ 'Compositori e CBT', 'Composers and the WTC' ],
                    'chair' => 'Chiara Bertoglio (Conservatorio “G. Cantelli” di Novara)',
                    'talks' => [
                        [
                            'speaker' => 'Maria Grazia Sità – Corrado Vitale (Conservatorio “F. Morlacchi” di Perugia)',
                            'title'   => [ 'Il jazz e il I libro del CBT', 'Jazz and WTC I' ],
                        ],
                        [
                            'speaker' => 'Danilo Karim Kaddouri (Independent scholar)',
                            'title'   => [ 'Igor’ Stravinsky e il Clavicembalo ben temperato', 'Igor’ Stravinsky and the WTC' ],
                        ],
                        [
                            'speaker' => 'Alessandro Mastropietro (Università di Catania)',
                            'title'   => [ 'Inclusivo-esclusivo: il Preludio in mi bem. min. BWV 853 in due composizioni di Luca Lombardi', 'Inclusive and Exclusive: the Eb minor Prelude BWV 853 in Two Compositions by Luca Lombardi' ],
                        ],
                    ],
                ],
                [
                    'time'  => '16.30',
                    'title' => [ 'Presentazione del volume', 'Book Presentation' ],
                    'talks' => [
                        [
                            'title' => [ 'Bach e l’Italia: Sguardi, scambi, convergenze (LIM 2022)', '' ],
                            'lines' => [
                                [ 'Curatrici: Chiara Bertoglio – Maria Borghesi', 'Editors: Chiara Bertoglio – Maria Borghesi' ],
                                [ 'in dialogo con Alberto Rizzuti (Università di Torino)', 'Discussant: Alberto Rizzuti (Università di Torino)' ],
                                [ 'moderatore: Raffaele Mellace (Università di Genova)', 'Chair: Raffaele Mellace (Università di Genova)' ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
