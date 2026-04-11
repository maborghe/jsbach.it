<?php
/**
 * Render callback for jsbach/site-nav block.
 * Menu data lives here in source code, not in the DB.
 */

$menu = [
	[
		'label'   => 'Chi siamo',
		'url'     => '/chisiamo',
		'icon'    => content_url( 'uploads/2026/02/punto-colorato.avif' ),
		'submenu' => [
			[ 'label' => 'Organi societari', 'url' => '/organisocietari' ],
			[ 'label' => 'Diventa socio',     'url' => '/associarsi' ],
			[ 'label' => 'Statuto',           'url' => '/regolamenti' ],
			[ 'label' => 'Patrocini',         'url' => '/patrocini' ],
			[ 'label' => 'Collaborazioni',    'url' => '/collaborazioni' ],
		],
	],
	[
		'label'   => 'Attività',
		'url'     => '/attivita',
		'icon'    => content_url( 'uploads/2026/02/semiminima-gialla.avif' ),
		'submenu' => [
			[ 'label' => 'Bach300',                    'url' => '/bach300' ],
			[ 'label' => 'Caffè con JSBach.it',        'url' => '/caffe-con-bach' ],
			[ 'label' => 'JSBach.it consiglia\u2026',  'url' => '/jsbach-it-consiglia' ],
			[ 'label' => 'A scuola con JSBach.it',     'url' => '/a-scuola-con-jsbach-it' ],
			[ 'label' => 'In sala con JSBach.it',      'url' => '/insalaconjsbach' ],
			[ 'label' => 'Ricerca',                    'url' => '/ricerca' ],
		],
	],
	[
		'label'   => 'Risorse',
		'url'     => '/risorse',
		'icon'    => content_url( 'uploads/2026/02/Pausa-colorata-4.avif' ),
		'submenu' => [
			[ 'label' => 'Profili',        'url' => '/profili' ],
			[ 'label' => 'Concerti',       'url' => '/concerti' ],
			[ 'label' => 'Bibliografia',   'url' => '/bibliografia' ],
			[ 'label' => 'Registrazioni',  'url' => '/registrazioni' ],
			[ 'label' => 'Rubriche',       'url' => '/rubriche' ],
			[ 'label' => 'Web',            'url' => '/sitografia' ],
		],
	],
	[
		'label'   => 'Contatti',
		'url'     => '/contatti',
		'icon'    => content_url( 'uploads/2025/10/Diesis-colorato.avif' ),
		'submenu' => [],
	],
];

$home = home_url();
?>
<nav class="jsbach-site-nav" aria-label="<?php esc_attr_e( 'Navigazione principale', 'jsbach' ); ?>">
	<ul class="jsbach-nav-list" role="menubar">
		<?php foreach ( $menu as $item ) :
			$has_sub = ! empty( $item['submenu'] );
		?>
		<li class="jsbach-nav-item<?php echo $has_sub ? ' has-submenu' : ''; ?>"
			role="none"
		>
			<a
				class="jsbach-nav-link"
				href="<?php echo esc_url( $home . $item['url'] ); ?>"
				role="menuitem"
				<?php if ( $has_sub ) : ?>
					aria-haspopup="true"
					aria-expanded="false"
				<?php endif; ?>
			>
				<span class="jsbach-nav-icon" aria-hidden="true">
					<img src="<?php echo esc_url( $item['icon'] ); ?>" alt="" />
				</span>
				<span class="jsbach-nav-label"><?php echo esc_html( $item['label'] ); ?></span>
			</a>

			<?php if ( $has_sub ) : ?>
			<ul class="jsbach-nav-submenu" role="menu" aria-label="<?php echo esc_attr( $item['label'] ); ?>">
				<?php foreach ( $item['submenu'] as $sub ) : ?>
				<li role="none">
					<a
						class="jsbach-nav-submenu-link"
						href="<?php echo esc_url( $home . $sub['url'] ); ?>"
						role="menuitem"
					><?php echo esc_html( $sub['label'] ); ?></a>
				</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</li>
		<?php endforeach; ?>
	</ul>
</nav>
