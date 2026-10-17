<?php
// Content data for the "JP24" Bach300 page.
return [
    'title'  => 'JP24',
    'banner' => [
        'src' => '/wp-content/uploads/bach300/jp24/jp24-banner.png',
        'src_mobile' => '/wp-content/uploads/bach300/jp24/jp24-banner-mobile.png',
        'alt' => 'JP24',
    ],
    'links'  => [
        [
            'label'   => 'Mostra',
            'url'     => '/bach300/jp24/mostra',
            'variant' => 'mostra',
        ],
        [
            'label'   => 'Convegni',
            'url'     => '#jp24-convegni',
            'variant' => 'convegni',
        ],
        [
            'label'   => 'Pacchetto didattico',
            'url'     => '#jp24-pacchetto-didattico',
            'variant' => 'pacchetto-didattico',
        ],
        [
            'label'   => 'Iniziative',
            'url'     => '#jp24-iniziative',
            'variant' => 'iniziative',
        ],
    ],
    'mostra' => [
        'title'      => 'MOSTRA',
        'paragraphs' => [
            <<<'HTML'
La mostra itinerante <strong>300 anni di Passione: La Johannes Passion di J.S. Bach (1724-2024)</strong> offre un'esperienza immersiva che delega la narrazione della Passione a fittizi "testimoni" coevi di Bach. La mostra, nella sua forma fisica (6 roll-up automontanti) e digitale, sarà presentata nel corso del 2024 in diversi Conservatori di musica e Festival musicali in tutta Italia.
HTML,
        ],
        'link'       => [
            'label'   => 'Visita la mostra',
            'url'     => '/bach300/jp24/mostra',
            'variant' => 'mostra',
        ],
    ],
    'convegni' => [
        'title'  => 'CONVEGNI',
        'events' => [
            [
                'intro' => <<<'HTML'
JSBach.it - Società Bachiana Italiana, insieme con l'Università degli Studi di Torino e l'Accademia Maghini presentano il pomeriggio di riflessioni "300 anni di Passione. Conversazione sulla Passione secondo Giovanni di Bach". Programma:
HTML,
                'days'  => [
                    [
                        'date'     => 'Mercoledì 23 ottobre h. 14.00 - 16.00',
                        'location' => 'Torino, Palazzo Nuovo (aula 13)',
                        'entries'  => [
                            [
                                'title'   => 'Bach, Lipsia e la grande musica vocale',
                                'speaker' => 'Raffaele Mellace, Università di Genova, presidente Società Bachiana Italiana',
                            ],
                            [
                                'title'   => 'Da Giovanni a Johann Sebastian: la teologia della Passione',
                                'speaker' => 'Chiara Bertoglio, Conservatorio di Cuneo',
                            ],
                            [
                                'title'   => 'Le passioni di Bach',
                                'speaker' => 'Alberto Rizzuti, Università di Torino',
                            ],
                            [
                                'title'   => 'Interpretare la Passione secondo Giovanni',
                                'speaker' => 'Luca Guglielmi, Escola Superior de Barcelona',
                            ],
                        ],
                        'notes'    => [
                            'L\'incontro è a conclusione del corso di "Storia della civiltà" del Dipartimento di Studi Umanistici di UniTo ed è parte del Festival BackToBach.',
                        ],
                    ],
                ],
            ],
            [
                'intro' => <<<'HTML'
JSBach.it - Società Bachiana Italiana, in collaborazione con l'<a href="https://fraumusika.eu/">Orchestra Frau Musika</a>, presentano una doppia giornata di studio attorno alla Passione secondo Giovanni.
HTML,
                'days'  => [
                    [
                        'date'     => 'Sabato 6 aprile h. 14.30 - 17.30',
                        'location' => 'Treviso, Auditorium S. Caterina',
                        'entries'  => [
                            [
                                'title'   => 'Dialogo sulla Passione secondo Giovanni',
                                'speaker' => '(Andrea Marcon e Raffaele Mellace)',
                            ],
                            [
                                'type' => 'label',
                                'text' => 'Relazioni',
                            ],
                            [
                                'title'   => 'Bach, Lipsia e la grande musica vocale',
                                'speaker' => 'Raffaele Mellace, Università di Genova, presidente Società Bachiana Italiana',
                            ],
                            [
                                'title'   => 'Da Giovanni a Johann Sebastian: la teologia della Passione',
                                'speaker' => 'Chiara Bertoglio, Conservatorio di Cuneo',
                            ],
                            [
                                'title'   => 'Le passioni di Bach',
                                'speaker' => 'Alberto Rizzuti, Università di Torino',
                            ],
                            [
                                'title'   => 'All\'ascolto della Passione secondo Giovanni: invenzione a tre voci',
                                'speaker' => '(Chiara Bertoglio, Raffaele Mellace, Alberto Rizzuti)',
                            ],
                        ],
                    ],
                    [
                        'date'     => 'Domenica 7 aprile, h. 10:00 - 13:00',
                        'location' => 'Vicenza, Teatro Olimpico, Odeo',
                        'entries'  => [
                            [
                                'type' => 'label',
                                'text' => 'Relazioni',
                            ],
                            [
                                'title'   => 'Bach, Lipsia e la grande musica vocale',
                                'speaker' => 'Raffaele Mellace, Università di Genova, presidente Società Bachiana Italiana',
                            ],
                            [
                                'title'   => 'Da Giovanni a Johann Sebastian: la teologia della Passione',
                                'speaker' => 'Chiara Bertoglio, Conservatorio di Cuneo',
                            ],
                            [
                                'title'   => 'Le passioni di Bach',
                                'speaker' => 'Alberto Rizzuti, Università di Torino',
                            ],
                            [
                                'title'   => 'All\'ascolto della Passione secondo Giovanni: invenzione a tre voci',
                                'speaker' => '(Chiara Bertoglio, Raffaele Mellace, Alberto Rizzuti)',
                            ],
                            [
                                'title'   => 'Tavola rotonda conclusiva',
                                'speaker' => '(Chiara Bertoglio, Maria Borghesi, Raffaele Mellace, Alberto Rizzuti)',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'didattico' => [
        'title'      => 'PACCHETTO DIDATTICO',
        'paragraphs' => [
            'La musica di Bach rappresenta un patrimonio imprescindibile per la storia della cultura occidentale, e ancora oggi vanta la capacità di saper comunicare, insegnare a trasmettere e vivere emozioni.',
            'La Società Bachiana Italiana ha scelto di rivolgersi agli studenti delle scuole secondarie di secondo grado (ma non solo) per condividere con loro l\'eredità che ci lascia la Passione secondo Giovanni.',
            'Seminari didattici a cura di Raffaele Mellace (Università di Genova | Presidente della Società Bachiana Italiana) e Chiara Bertoglio (Conservatorio di musica di Cuneo).',
        ],
        'lessons'    => [
            [
                'label' => 'Lezione I',
                'title' => 'Lipsia, 7 aprile 1724: un felice incontro',
                'author' => 'di Raffaele Mellace',
                'url'   => 'https://youtube.com/live/DOvNAYJZn7Y',
                'image' => '/wp-content/uploads/bach300/jp24/seminario-lezione-1.jpg',
                'alt'   => 'Lezione I: Lipsia, 7 aprile 1724: un felice incontro',
            ],
            [
                'label' => 'Lezione II',
                'title' => 'La teologia della passione: testo e musica',
                'author' => 'di Chiara Bertoglio',
                'url'   => 'https://youtube.com/live/oMK-pgtXD1k',
                'image' => '/wp-content/uploads/bach300/jp24/seminario-lezione-2.jpg',
                'alt'   => 'Lezione II: La teologia della passione: testo e musica',
            ],
        ],
        'bibliography' => [
            'label'    => 'Scarica la bibliografia di approfondimento',
            'url'      => '/wp-content/uploads/bach300/jp24/bibliografia-approfondimento.pdf',
            'previews' => [
                [
                    'image' => '/wp-content/uploads/bach300/jp24/bibliografia-anteprima-1.png',
                    'alt'   => 'Bibliografia JP24 - anteprima pagina 1',
                ],
                [
                    'image' => '/wp-content/uploads/bach300/jp24/bibliografia-anteprima-2.png',
                    'alt'   => 'Bibliografia JP24 - anteprima pagina 2',
                ],
            ],
        ],
        'quiz' => [
            'paragraph' => <<<'HTML'
Inoltre, tramite i canali social sono stati diffusi dei quiz riguardanti la Passione secondo Giovanni, scaricabili in formato PDF a <a href="/wp-content/uploads/bach300/jp24/quiz-passione-secondo-giovanni.pdf">questo link</a>.
HTML,
        ],
    ],
    'initiatives' => [
        'title' => 'INIZIATIVE',
        'intro' => [
            <<<'HTML'
Conosci tutte le iniziative sulla Passione secondo Giovanni in programma per il 2024, e trova quella più vicina a te. Molte sono in collaborazione con la Società Bachiana Italiana, e aderiscono al progetto JP24.
HTML,
            <<<'HTML'
Se sei un organizzatore o vuoi segnalarcene di mancanti, scrivi a <a href="mailto:performance@jsbach.it?subject=Concerti%20per%20JP24">performance@jsbach.it</a>.
HTML,
        ],
        'items' => [
            [
                'date'     => 'Venerdì 7 febbraio',
                'location' => 'Bologna, Museo Internazionale e Biblioteca della Musica - h. 17.30',
                'title'    => 'Tre secoli di Passione',
                'lines'    => [
                    [
                        'text' => 'con Maria Borghesi e Pier Francesco Micciché - a cura di Athena Musica',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Domenica 27 ottobre',
                'location' => 'Torino, Conservatorio - h. 16.30',
                'title'    => 'Johannes Passion BWV 245, dir. Luca Guglielmi',
                'lines'    => [
                    [
                        'text' => 'Coro e Orchestra dell\'Accademia Maghini',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Sabato 26 ottobre',
                'location' => 'Luserna San Giovanni, Tempio Valdese - h. 21.00',
                'title'    => 'Johannes Passion BWV 245, dir. Luca Guglielmi',
                'lines'    => [
                    [
                        'text' => 'Coro e Orchestra dell\'Accademia Maghini',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Mercoledì 23 ottobre',
                'location' => 'Torino, Università degli Studi, Palazzo Nuovo (aula 13) - h. 14:00-16:00',
                'title'    => '300 anni di Passione. Conversazione sulla Passione secondo Giovanni di Bach.',
                'lines'    => [
                    [
                        'text' => 'Con Raffaele Mellace (Società Bachiana Italiana e Università di Genova), Alberto Rizzuti (Università di Torino), Chiara Bertoglio (Conservatorio di Cuneo) e Luca Guglielmi (Escola Superior de Musica di Barcellona).',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Martedì 22 ottobre',
                'location' => 'Bra, Coro della Chiesa di S. Chiara - h. 18.00 e 21.00',
                'title'    => 'Presentazione della mostra "300 anni di Passione. La Johannes Passion di J. S. Bach (1724-2024)" - a cura di Raffaele Mellace, Chiara Bertoglio, Maria Borghesi - e',
                'lines'    => [
                    [
                        'text' => 'Introduzione all\'ascolto "Passione secondo Giovanni" BWV 245 di Johann Sebastian Bach',
                    ],
                    [
                        'text' => 'con Chiara Bertoglio',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Lunedì 21 ottobre',
                'location' => 'Cuneo, Sala "G. Mosca" del Conservatorio - h. 18.00',
                'title'    => 'Presentazione della mostra "300 anni di Passione. La Johannes Passion di J. S. Bach (1724-2024)" - a cura di Raffaele Mellace, Chiara Bertoglio, Maria Borghesi - e',
                'lines'    => [
                    [
                        'text' => 'Introduzione all\'ascolto "Passione secondo Giovanni" BWV 245 di Johann Sebastian Bach',
                    ],
                    [
                        'text' => 'con Chiara Bertoglio',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Venerdì 18 ottobre',
                'location' => 'Alba, Aula Magna Liceo "L. Da Vinci" - h. 17.00',
                'title'    => 'Presentazione della mostra "300 anni di Passione. La Johannes Passion di J. S. Bach (1724-2024)" - a cura di Raffaele Mellace, Chiara Bertoglio, Maria Borghesi - e',
                'lines'    => [
                    [
                        'text' => 'Introduzione all\'ascolto "Passione secondo Giovanni" BWV 245 di Johann Sebastian Bach',
                    ],
                    [
                        'text' => 'con Pier Francesco Micciché',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Lunedì 14 ottobre',
                'location' => 'Vicenza, Odeo del Teatro Olimpico - h. 19.30',
                'title'    => 'Fare musica, fare teatro: Le Passioni di J. S. Bach, teatro dell\'anima',
                'lines'    => [
                    [
                        'text' => 'dialogo tra Raffaele Mellace (Presidente di JSBach.it - Società Bachiana Italiana) e',
                    ],
                    [
                        'text' => 'Roberto Cuppone (regista)',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Sabato 4 ottobre',
                'location' => 'Castelfiorentino, Chiesa San Francesco - h. 21.00',
                'title'    => 'Johannes Passion BWV 245, dir. Umberto Cerini',
                'lines'    => [
                    [
                        'text' => 'Ensemble Lilium Cantores e Coro Der geist von Bach',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Domenica 22 settembre',
                'location' => 'Lecce, Duomo - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Sabino Manzo',
                'lines'    => [
                    [
                        'text' => 'Cappella Musicale S. Teresa dei Maschi, Florilegium Vocis Choir,',
                    ],
                    [
                        'text' => 'Polifonica Barese "Biagio Grimaldi"',
                    ],
                ],
            ],
            [
                'date'     => 'Sabato 21 settembre',
                'location' => 'Bari, Cattedrale - h. 21.00',
                'title'    => 'Johannes Passion BWV 245, dir. Sabino Manzo',
                'lines'    => [
                    [
                        'text' => 'Cappella Musicale S. Teresa dei Maschi, Florilegium Vocis Choir,',
                    ],
                    [
                        'text' => 'Polifonica Barese "Biagio Grimaldi"',
                    ],
                ],
            ],
            [
                'date'     => 'Domenica 19 maggio',
                'location' => 'Vicenza, Teatro Olimpico - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Patrick Ayrton',
                'lines'    => [
                    [
                        'text' => 'Conservatorio di musica "A. Pedrollo" di Vicenza',
                    ],
                ],
            ],
            [
                'date'     => 'Sabato 11 maggio',
                'location' => 'Bergamo, Chiesa SS. Bartolomeo e Stefano - h. 21.00',
                'title'    => 'Johannes Passion BWV 245, dir. Giovanni Duci',
                'lines'    => [
                    [
                        'text' => 'Conservatorio di musica "L. Marenzio" di Brescia e Darfo',
                    ],
                ],
            ],
            [
                'date'     => 'Venerdì 10 maggio',
                'location' => 'Brescia, Chiesa S. Giuseppe - h. 21.00',
                'title'    => 'Johannes Passion BWV 245, dir. Giovanni Duci',
                'lines'    => [
                    [
                        'text' => 'Conservatorio di musica "L. Marenzio" di Brescia e Darfo',
                    ],
                ],
            ],
            [
                'date'     => 'Giovedì 9 maggio',
                'location' => 'Breno, Duomo - h. 21.00',
                'title'    => 'Johannes Passion BWV 245, dir. Giovanni Duci',
                'lines'    => [
                    [
                        'text' => 'Conservatorio di musica "L. Marenzio" di Brescia e Darfo',
                    ],
                ],
            ],
            [
                'date'     => 'Lunedì 8 aprile',
                'location' => 'Vicenza, Teatro Olimpico - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Andrea Marcon',
                'lines'    => [
                    [
                        'text' => 'Orchestra Frau Musika',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Domenica 7 aprile',
                'location' => 'Perugia, Basilica di S. Pietro - h. 17.30',
                'title'    => 'Johannes Passion BWV 245, dir. Fabio Ciofini',
                'lines'    => [
                    [
                        'text' => 'Accademia Hermans, Fondazione Brunello e Federica Cucinelli e gli Amici della Musica di Perugia',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'location' => 'Treviso, Chiesa di S. Nicolò - h. 15.45',
                'title'    => 'Johannes Passion BWV 245, dir. Andrea Marcon',
                'lines'    => [
                    [
                        'text' => 'Orchestra Frau Musika',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Sabato 6 aprile',
                'location' => 'Carpi (MO), Teatro comunale - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Fabio Ciofini',
                'lines'    => [
                    [
                        'text' => 'Accademia Hermans',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'location' => 'Verona, Chiesa di S. Fermo - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Andrea Marcon',
                'lines'    => [
                    [
                        'text' => 'Orchestra Frau Musika',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Venerdì 5 aprile',
                'location' => 'Spoleto (PG), Teatro Gian Carlo Menotti - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Fabio Ciofini',
                'lines'    => [
                    [
                        'text' => 'Accademia Hermans',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'location' => 'Feltre, Concattedrale di S. Pietro Apostolo - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Andrea Marcon',
                'lines'    => [
                    [
                        'text' => 'Orchestra Frau Musika',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Giovedì 4 aprile',
                'location' => 'Terni (PG)',
                'title'    => 'Johannes Passion BWV 245, dir. Fabio Ciofini',
                'lines'    => [
                    [
                        'text' => 'Accademia Hermans',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Mercoledì 3 aprile',
                'location' => 'Terni (PG), Sala Franchi - h. 17.00',
                'title'    => 'La "Johannes Passion" nel suo 300° anniversario',
                'lines'    => [
                    [
                        'text' => 'Conferenza di Chiara Bertoglio, con Silvia Paparelli',
                    ],
                    [
                        'text' => 'Conservatorio di musica "G. Briccialdi" di Terni (PG)',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Venerdì 29 marzo',
                'location' => 'Milano, Auditorium Fondazione Cariplo - h. 20.00',
                'title'    => 'Johannes Passion BWV 245, dir. Ruben Jais',
                'lines'    => [
                    [
                        'text' => 'Orchestra sinfonica "G. Verdi"',
                    ],
                ],
            ],
            [
                'date'     => 'Martedì 26 marzo',
                'location' => 'Milano, Auditorium Fondazione Cariplo - h. 20.00',
                'title'    => 'Johannes Passion BWV 245, dir. Ruben Jais',
                'lines'    => [
                    [
                        'text' => 'Orchestra sinfonica "G. Verdi"',
                    ],
                ],
            ],
            [
                'date'     => 'Domenica 24 marzo',
                'location' => 'Martinengo (BG), Chiesa di S. Maria dell\'Incoronata - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Massimo Grechi',
                'lines'    => [
                    [
                        'text' => 'Magnificat Choir & Consort',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Sabato 23 marzo',
                'location' => 'Caravaggio (BG), Chiesa dei SS. Fermo e Rustico - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Massimo Grechi',
                'lines'    => [
                    [
                        'text' => 'Magnificat Choir & Consort',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'location' => 'Vigevano (PV), Cattedrale di S. Ambrogio - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Marco Berrini',
                'lines'    => [
                    [
                        'text' => 'Coro Giovanile Italiano - Orchestra Giovanile Italiana',
                    ],
                ],
            ],
            [
                'date'     => 'Venerdì 22 marzo',
                'location' => 'Bergamo, Chiesa dei SS. Bartolomeo e Stefano - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Marco Berrini',
                'lines'    => [
                    [
                        'text' => 'Coro Giovanile Italiano - Orchestra Giovanile Italiana',
                    ],
                ],
            ],
            [
                'date'     => 'Giovedì 21 marzo',
                'location' => 'Firenze, Opera Medicea Laurenziana - h. 21.00',
                'title'    => 'Johannes Passion BWV 245, dir. Umberto Cerini',
                'lines'    => [
                    [
                        'text' => 'In Caelestes Thesauros',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'location' => 'Pavia, Chiesa di S. Maria del Carmine - h. 20.30',
                'title'    => 'Johannes Passion BWV 245, dir. Marco Berrini',
                'lines'    => [
                    [
                        'text' => 'Coro Giovanile Italiano - Orchestra Giovanile Italiana',
                    ],
                ],
            ],
            [
                'date'     => 'Sabato 16 marzo',
                'location' => 'Perugia, Auditorium S. Cecilia - h. 17.30',
                'title'    => 'La "Johannes Passion" a trecento anni dalla prima esecuzione',
                'lines'    => [
                    [
                        'text' => 'Conferenza di Chiara Bertoglio, con Silvia Paparelli',
                    ],
                    [
                        'text' => 'Fondazione Brunello e Federica Cucinelli e Conservatorio di musica "Morlacchi" di Perugia',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Venerdì 15 marzo',
                'location' => 'Martinengo (BG), Convento di S. Maria dell\'Incoronata - h. 20.30',
                'title'    => 'La "Johannes Passion" di J. S. Bach: storia di un capolavoro',
                'lines'    => [
                    [
                        'text' => 'Conferenza a c. di Massimo Grechi',
                    ],
                    [
                        'text' => 'Magnificat Choir & Consort',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
            [
                'date'     => 'Giovedì 14 marzo',
                'location' => 'Caravaggio (BG), Chiesa di S. Bernardino - h. 21.00',
                'title'    => 'La "Johannes Passion" di J. S. Bach: storia di un capolavoro',
                'lines'    => [
                    [
                        'text' => 'Conferenza a c. di Massimo Grechi',
                    ],
                    [
                        'text' => 'Magnificat Choir & Consort',
                    ],
                    [
                        'text'    => 'in collaborazione con JSBach.it - Società Bachiana Italiana',
                        'variant' => 'highlight',
                    ],
                ],
            ],
        ],
    ],
];
