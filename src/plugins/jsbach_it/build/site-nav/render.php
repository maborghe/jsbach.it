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

$home               = home_url();
$nav_id             = wp_unique_id( 'jsbach-site-nav-' );
$drawer_id          = $nav_id . '-drawer';
$mobile_accent_icon = content_url( 'uploads/2026/02/punto-colorato.avif' );
?>
<nav
	class="jsbach-site-nav"
	data-jsbach-site-nav
	aria-label="<?php esc_attr_e( 'Navigazione principale', 'jsbach' ); ?>"
>
	<div class="jsbach-site-nav__mobile-bar">
		<button
			type="button"
			class="jsbach-nav-toggle"
			aria-expanded="false"
			aria-controls="<?php echo esc_attr( $drawer_id ); ?>"
			aria-label="<?php esc_attr_e( 'Apri menu di navigazione', 'jsbach' ); ?>"
			data-open-label="<?php echo esc_attr__( 'Apri menu di navigazione', 'jsbach' ); ?>"
			data-close-label="<?php echo esc_attr__( 'Chiudi menu di navigazione', 'jsbach' ); ?>"
		>
			<span class="jsbach-nav-toggle__icon" aria-hidden="true">
				<span></span>
				<span></span>
				<span></span>
			</span>
		</button>

		<span class="jsbach-nav-mobile-accent" aria-hidden="true">
			<img src="<?php echo esc_url( $mobile_accent_icon ); ?>" alt="" />
		</span>
	</div>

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

	<div
		class="jsbach-nav-drawer"
		id="<?php echo esc_attr( $drawer_id ); ?>"
		aria-hidden="true"
		inert
	>
		<button
			type="button"
			class="jsbach-nav-drawer__backdrop"
			data-jsbach-nav-backdrop
			tabindex="-1"
			aria-hidden="true"
		></button>

		<div
			class="jsbach-nav-drawer__panel"
			role="dialog"
			aria-modal="true"
			aria-label="<?php esc_attr_e( 'Menu di navigazione', 'jsbach' ); ?>"
		>
			<div class="jsbach-nav-drawer__header">
				<span class="jsbach-nav-drawer__accent" aria-hidden="true">
					<img src="<?php echo esc_url( $mobile_accent_icon ); ?>" alt="" />
				</span>

				<button
					type="button"
					class="jsbach-nav-drawer__close"
					data-jsbach-nav-close
					aria-label="<?php esc_attr_e( 'Chiudi menu di navigazione', 'jsbach' ); ?>"
				>
					<span class="jsbach-nav-drawer__close-icon" aria-hidden="true"></span>
				</button>
			</div>

			<ul class="jsbach-nav-mobile-list">
				<?php foreach ( $menu as $index => $item ) :
					$has_sub    = ! empty( $item['submenu'] );
					$submenu_id = $nav_id . '-mobile-submenu-' . $index;
				?>
				<li class="jsbach-nav-mobile-item<?php echo $has_sub ? ' has-submenu' : ''; ?>">
					<div class="jsbach-nav-mobile-row">
						<a
							class="jsbach-nav-mobile-link"
							href="<?php echo esc_url( $home . $item['url'] ); ?>"
						><?php echo esc_html( $item['label'] ); ?></a>

						<?php if ( $has_sub ) : ?>
						<button
							type="button"
							class="jsbach-nav-mobile-toggle"
							aria-expanded="false"
							aria-controls="<?php echo esc_attr( $submenu_id ); ?>"
							aria-label="<?php echo esc_attr( sprintf( __( 'Apri sottomenu %s', 'jsbach' ), $item['label'] ) ); ?>"
							data-open-label="<?php echo esc_attr( sprintf( __( 'Apri sottomenu %s', 'jsbach' ), $item['label'] ) ); ?>"
							data-close-label="<?php echo esc_attr( sprintf( __( 'Chiudi sottomenu %s', 'jsbach' ), $item['label'] ) ); ?>"
						>
							<span class="jsbach-nav-mobile-toggle-icon" aria-hidden="true"></span>
						</button>
						<?php endif; ?>
					</div>

					<?php if ( $has_sub ) : ?>
					<ul class="jsbach-nav-mobile-submenu" id="<?php echo esc_attr( $submenu_id ); ?>" hidden>
						<?php foreach ( $item['submenu'] as $sub ) : ?>
						<li>
							<a
								class="jsbach-nav-mobile-submenu-link"
								href="<?php echo esc_url( $home . $sub['url'] ); ?>"
							><?php echo esc_html( $sub['label'] ); ?></a>
						</li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</nav>
