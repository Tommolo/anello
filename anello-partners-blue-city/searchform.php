<?php
/**
 * Modulo di ricerca.
 *
 * @package Anello
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label style="display:block;font-size:.9rem;font-weight:600;color:var(--color-navy);margin-bottom:6px;">
		<?php esc_html_e( 'Cerca nel sito', 'anello' ); ?>
	</label>
	<div style="display:flex;gap:8px;">
		<input type="search" name="s" class="search-field"
			placeholder="<?php esc_attr_e( 'Parole chiave…', 'anello' ); ?>"
			value="<?php echo get_search_query(); ?>"
			style="flex:1;padding:12px 14px;border:1px solid var(--color-line);border-radius:8px;font:inherit;background:#fff;">
		<button type="submit" class="btn btn--gold"><?php esc_html_e( 'Cerca', 'anello' ); ?></button>
	</div>
</form>
