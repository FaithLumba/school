	<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */
?>
<address <?php echo get_block_wrapper_attributes(); ?>>
	<?php if ( $attributes[ 'svgIcon' ] ) : ?>
		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" role="img" aria-label="Email Icon">
			<path d="M22 16.92V19C22 19.55 21.55 20 21 20C10.51 20 4 13.49 4 3C4 2.45 4.45 2 5 2H7.09C7.58 2 8 2.36 8.08 2.84L8.42 5.05C8.49 5.48 8.34 5.91 8.03 6.22L6.59 7.66C8.06 10.94 10.94 13.82 14.22 15.29L15.66 13.85C15.97 13.54 16.4 13.39 16.83 13.46L19.04 13.8C19.52 13.88 19.88 14.3 19.88 14.79V16.92Z"
			stroke="#000000"
			stroke-width="2"
			stroke-linecap="round"
			stroke-linejoin="round"
			fill="none"/>
		</svg>
	<?php endif; ?>
	<p><?php echo wp_kses_post( get_post_meta( 96, 'company_phone', true ) ); ?></p>
</address>	

