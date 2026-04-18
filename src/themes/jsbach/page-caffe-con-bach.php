<?php
/*
Template Name: Caffè con Bach
*/
get_header();

// Load episode data from the jsbach_it plugin data directory
$data_file = WP_PLUGIN_DIR . '/jsbach_it/data/caffe-con-bach.php';
$episodes  = file_exists( $data_file ) ? require $data_file : [];
?>

<main class="wp-site-blocks page-caffe-con-bach">

    <h1 class="wp-block-post-title">Un caffè con JSBach.it</h1>

    <section class="caffe-intro">

        <div class="jsbach-side-section">
            <?php echo render_block( [
                'blockName'    => 'jsbach/side-heading',
                'attrs'        => [ 'title' => 'PRENDIAMO UN CAFFÈ ?', 'level' => 'h2' ],
                'innerBlocks'  => [],
                'innerHTML'    => '',
                'innerContent' => [],
            ] ); ?>
            <p>&#8220;Uno di questi giorni ci prendiamo un caffè insieme&#8221;. Una frase sentita e detta tante volte, che racchiude nella tazzina di espresso, simbolo della &#8220;dolce vita&#8221; italiana nonostante il sapore amarognolo del caffè, il piacere di un incontro informale, meno impegnativo del pranzo o della cena, ma nel quale possono nascere amicizie, scambi fecondi e idee proficue.</p>
        </div>

        <div class="jsbach-side-section">
            <?php echo render_block( [
                'blockName'    => 'jsbach/side-heading',
                'attrs'        => [ 'title' => 'CAFFÈ A LIPSIA', 'level' => 'h2' ],
                'innerBlocks'  => [],
                'innerHTML'    => '',
                'innerContent' => [],
            ] ); ?>
            <p>Nella Lipsia di Bach non c&#8217;era né la napoletana, né la moka, né la macchinetta del bar; tuttavia, il caffè c&#8217;era, eccome, con il suo buon profumo e con il suo aspetto conviviale. Al Café Zimmermann Bach, Telemann ed altri amici si ritrovavano per stare insieme e far musica; tra una tazzina e l&#8217;altra il mondo udì per la prima volta molti dei capolavori strumentali di Bach.</p>
            <p>All&#8217;inebriante bevanda, com&#8217;è noto, Bach dedicò addirittura una Cantata, la <em>Cantata del Caffè</em>, che ha la particolarità di essere la composizione più simile a un&#8217;opera buffa che troviamo nella sua immensa produzione. La protagonista è una fanciulla innamorata del caffè, che deve negoziare con il suo burbero padre le delizie dell&#8217;amore o quelle della tazzulella &#8211; e, saggiamente, sceglie le prime sapendo che comunque avrà modo di recuperare le seconde.</p>
        </div>

        <div class="jsbach-side-section">
            <?php echo render_block( [
                'blockName'    => 'jsbach/side-heading',
                'attrs'        => [ 'title' => 'UN CAFFÈ CON JSBACH.IT', 'level' => 'h2' ],
                'innerBlocks'  => [],
                'innerHTML'    => '',
                'innerContent' => [],
            ] ); ?>
            <p>La serie di video <em>Un caffè con JSBach.it</em> vuole perciò riprendere il piacere del prendersi un caffè insieme, la voglia di incontrarsi per parlare di musica e non solo, la possibilità di farlo in un contesto informale ma non disimpegnato. Incontreremo, con voi e per voi, musicisti e musicologi di primo piano nella scena italiana e internazionale, per chiacchierare con loro nell&#8217;atmosfera rilassata e piacevole di un Café Zimmermann&#8230;virtuale.</p>
        </div>

    </section>

    <?php if ( ! empty( $episodes ) ) : ?>
    <div class="caffe-grid">
        <?php foreach ( $episodes as $ep ) :
            echo render_block( [
                'blockName' => 'jsbach/caffe-episode',
                'attrs'     => [
                    'number'     => (int) $ep['num'],
                    'title'      => $ep['title'],
                    'subtitle'   => $ep['subtitle'],
                    'guest'      => $ep['guest'],
                    'conducono'  => $ep['conducono'],
                    'imageUrl'   => $ep['image'],
                    'youtubeUrl' => $ep['youtube'],
                ],
                'innerBlocks'  => [],
                'innerHTML'    => '',
                'innerContent' => [],
            ] );
        endforeach; ?>
    </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
