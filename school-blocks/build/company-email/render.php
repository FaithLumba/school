	<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */
?>
<address <?php echo get_block_wrapper_attributes(); ?>>
	<?php if ( $attributes[ 'svgIcon' ] ) : ?>
		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" role="img" aria-label="Email Icon">
			<path d="M3 6H21V18H3V6Z
			M3 6L12 13L21 6"
			stroke="#000000"
			stroke-width="2"
			stroke-linecap="round"
			stroke-linejoin="round"
			fill="none"/>
		</svg>
	<?php endif; ?>
	<p><?php echo wp_kses_post( get_post_meta( 96, 'company_email', true ) ); ?></p>
</address>	
