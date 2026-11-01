<?php
// Content data for the "Convegno CBT / Call for papers" Bach300 page.
$convegno = require __DIR__ . '/bach300-cbt22-convegno.php';

return [
    'title'    => 'Call for papers',
    'banner'   => $convegno['banner'],
    'hero'     => [
        'title'    => 'CBT 300 anni dopo',
        'subtitle' => 'Torino, Biblioteca civica musicale “Andrea Della Corte”',
        'dates'    => '21 - 22 giugno 2022',
    ],
    'lead'     => 'Call for papers',
    'pdf'      => [
        'label' => 'Scarica il PDF',
        'url'   => '/wp-content/uploads/bach300/cbt22/convegno/call-for-papers.pdf',
    ],
    'sections' => [
        [
            'title' => 'Occasione',
            'html'  => <<<'HTML'
<p>Lo splendido frontespizio del manoscritto autografo del primo libro <em>Clavicembalo ben temperato</em> si chiude con la data &ldquo;1722&rdquo;, scritta di pugno da Johann Sebastian Bach. A tre secoli di distanza dalla redazione della prima serie di ventiquattro Preludi e fughe, si invita la comunit&agrave; scientifica internazionale a riflettere su molteplici aspetti di quest&rsquo;opera fondamentale.</p>
HTML,
        ],
        [
            'title' => 'Dove',
            'html'  => <<<'HTML'
<p>Il convegno avr&agrave; luogo a Torino nella splendida Villa della Tesoriera, dimora barocca immersa nel verde, sorta appena pochi anni prima che Bach si apprestasse a comporre il <em>Clavicembalo ben temperato</em>. Oggi la villa ospita la biblioteca civica musicale intitolata al musicologo Andrea Della Corte.</p>
HTML,
        ],
        [
            'title' => 'Keynote',
            'html'  => <<<'HTML'
<p>Al cuore dell&rsquo;incontro vi sar&agrave; la lectio magistralis offerta da Prof. Yo Tomita (Queen&rsquo;s University Belfast), uno dei pi&ugrave; illustri studiosi bachiani nel panorama internazionale, che da oltre trent&rsquo;anni pone le raccolte dei 48 Preludi e fughe al centro dei suoi interessi.</p>
HTML,
        ],
        [
            'title' => 'Proposte',
            'html'  => <<<'HTML'
<p>Come continuazione ideale del convegno internazionale &ldquo;Bach e l&rsquo;Italia&rdquo; (2020), JSBach.it &ndash; Societ&agrave; Bachiana Italiana, insieme con l&rsquo;Universit&agrave; degli Studi di Torino e la Biblioteca civica musicale &ldquo;Andrea della Corte&rdquo; di Torino, invitano a proporre relazioni (15 min.), panels e lecture-recitals (25 min.) su argomenti connessi al <em>Clavicembalo ben temperato</em>.</p>
<p>Un elenco non esaustivo di possibili argomenti include:</p>
<ul>
<li>Cosa ben temperato? Questioni di organologia e prassi esecutiva</li>
<li>Come ben temperato? Temperamento, accordatura etc.</li>
<li>Prospettive compositive e analitiche</li>
<li>Il CBT e i suoi modelli &ndash; Il CBT come modello</li>
<li>Ricezione creativa: arrangiamenti, trascrizioni, lavori ispirati al CBT</li>
<li>Il CBT nelle arti e nei media</li>
<li>Storia della performance</li>
<li>Il ruolo del CBT nella didattica e nella formazione</li>
<li>Bibliografia testuale: edizioni critiche, Urtext, pratiche</li>
<li>Filologia testuale: fonti, trasmissione</li>
</ul>
<p>Ogni proposta dovr&agrave; includere:</p>
<ul>
<li>il titolo della relazione</li>
<li>il nome del relatore/dei relatori e relativa affiliazione</li>
<li>eventuali strumenti per il lecture/recital</li>
<li>una biografia del relatore/dei relatori (max 200 parole)</li>
<li>una sintesi della relazione (max 300 parole)</li>
</ul>
<p>&Egrave; preferibile concentrarsi sul primo volume del CBT, ma saranno considerate e ugualmente benvenute proposte che considerino tutti i 48 Preludi e fughe. Le lingue del convegno saranno l&rsquo;italiano e l&rsquo;inglese.</p>
HTML,
        ],
        [
            'title' => 'Invio',
            'html'  => <<<'HTML'
<p>Le proposte dovranno essere inviate entro e non oltre il 31 marzo 2022 attraverso il seguente <a href="https://docs.google.com/forms/d/e/1FAIpQLSd4AhOuMJlDLk91pvnQOWt7X8mqqBO5KiWmKPVWCj2pmrMt5Q/viewform?pli=1" target="_blank" rel="noopener noreferrer">Google form</a>.</p>
<p>Per qualsiasi informazione, scrivere all&rsquo;indirizzo <a href="mailto:ricerca@jsbach.it">ricerca@jsbach.it</a></p>
HTML,
        ],
        [
            'title' => 'Covid-19',
            'html'  => <<<'HTML'
<p>Si informa sin d&rsquo;ora che saranno ammessi a partecipare al convegno soltanto coloro che siano in possesso di Super GreenPass o equivalente documentazione richiesta dagli enti governativi italiani al fine di contenere la pandemia da Covid-19.</p>
HTML,
        ],
        [
            'title' => 'Comitato<br>scientifico',
            'html'  => <<<'HTML'
<p>Chiara Bertoglio (Facolt&agrave; Teologica dell&rsquo;Italia Settentrionale); Maria Borghesi (Conservatorio di musica ISSM &ldquo;C. Vittadini&rdquo; di Pavia); Raffaele Mellace (Universit&agrave; degli Studi di Genova); Matteo Messori (Conservatorio di Genova e Bergamo); Alberto Rizzuti (Universit&agrave; degli Studi di Torino)</p>
HTML,
        ],
    ],
    'partners' => [ $convegno['partners'][0] ],
];
