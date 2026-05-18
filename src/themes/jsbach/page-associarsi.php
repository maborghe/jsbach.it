<?php
/*
Template Name: Associarsi
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/associarsi.php';
?>

<main class="wp-site-blocks page-associarsi">

    <h1 class="wp-block-post-title"><?php echo esc_html( $data['title'] ); ?></h1>

    <section class="associarsi-intro" aria-label="Introduzione">
        <?php foreach ( $data['intro'] as $paragraph ) : ?>
            <p><?php echo wp_kses_post( $paragraph ); ?></p>
        <?php endforeach; ?>
    </section>

    <?php if ( ! empty( $data['action_cards'] ) ) : ?>
    <section class="associarsi-actions" aria-label="Come associarsi e regolamenti">
        <?php foreach ( $data['action_cards'] as $card ) : ?>
            <article class="associarsi-action-card">
                <p class="associarsi-action-card__eyebrow"><?php echo esc_html( $card['eyebrow'] ); ?></p>
                <h2 class="associarsi-action-card__text"><?php echo esc_html( $card['text'] ); ?></h2>
                <a class="associarsi-action-card__link" href="<?php echo esc_url( $card['link']['url'] ); ?>">
                    <?php echo esc_html( $card['link']['label'] ); ?>
                </a>
            </article>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <section class="associarsi-section associarsi-members" aria-labelledby="associarsi-members-title">
        <h2 id="associarsi-members-title" class="associarsi-section-title"><?php echo esc_html( $data['member_types_title'] ); ?></h2>

        <div class="associarsi-member-grid">
            <?php foreach ( $data['member_types'] as $member_type ) : ?>
                <article class="associarsi-member-card">
                    <h3 class="associarsi-member-card__title"><?php echo esc_html( $member_type['name'] ); ?></h3>

                    <?php if ( ! empty( $member_type['description'] ) ) : ?>
                        <p class="associarsi-member-card__description"><?php echo esc_html( $member_type['description'] ); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="associarsi-members__note"><?php echo esc_html( $data['member_types_note'] ); ?></p>
    </section>

    <section class="associarsi-section associarsi-fees" aria-labelledby="associarsi-fees-title">
        <h2 id="associarsi-fees-title" class="associarsi-section-title"><?php echo esc_html( $data['fees']['title'] ); ?></h2>

        <div class="associarsi-fees__table-wrap">
            <table class="associarsi-fees__table">
                <caption class="screen-reader-text"><?php echo esc_html( $data['fees']['title'] ); ?></caption>
                <thead>
                    <tr>
                        <?php foreach ( $data['fees']['columns'] as $column ) : ?>
                            <th scope="col"><?php echo esc_html( $column ); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $data['fees']['rows'] as $row ) : ?>
                        <tr>
                            <th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
                            <?php foreach ( $row['values'] as $value ) : ?>
                                <td><?php echo esc_html( $value ); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="associarsi-section associarsi-payments" aria-labelledby="associarsi-payments-title">
        <h2 id="associarsi-payments-title" class="associarsi-section-title"><?php echo esc_html( $data['payments_title'] ); ?></h2>

        <div class="associarsi-payment-grid">
            <?php foreach ( $data['payments'] as $payment ) : ?>
                <article class="associarsi-payment-card">
                    <h3 class="associarsi-payment-card__title"><?php echo esc_html( $payment['title'] ); ?></h3>

                    <div class="associarsi-payment-card__body">
                        <?php foreach ( $payment['paragraphs'] as $paragraph ) : ?>
                            <p><?php echo wp_kses_post( $paragraph ); ?></p>
                        <?php endforeach; ?>
                    </div>

                    <?php if ( ! empty( $payment['button'] ) ) : ?>
                        <a class="associarsi-payment-card__button" href="<?php echo esc_url( $payment['button']['url'] ); ?>">
                            <?php echo esc_html( $payment['button']['label'] ); ?>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
