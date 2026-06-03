<?php
/**
 * Template part for displaying a message when posts are not found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Armada_Hoffler_Theme
 */

?>

<section>

	<header class="page-header">
		<?php if ( is_search() ) : ?>

			<h1 class="page-title">
				<?php
				printf(
					/* translators: 1: search result title. 2: search term. */
					'<h1 class="page-title">%1$s <span>%2$s</span></h1>',
					esc_html__( 'Search results for:', 'armada-hoffler-theme' ),
					get_search_query()
				);
				?>
			</h1>

		<?php else : ?>

			<h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'armada-hoffler-theme' ); ?></h1>

		<?php endif; ?>
	</header><!-- .page-header -->

	<div <?php armada_hoffler_theme_content_class( 'page-content' ); ?>>
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) :
			?>

			<p>
				<?php esc_html_e( 'Your site is set to show the most recent posts on your homepage, but you haven&rsquo;t published any posts.', 'armada-hoffler-theme' ); ?>
			</p>

			<p>
				<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">
					<?php
					/* translators: 1: link to WP admin new post page. */
					esc_html_e( 'Add or publish posts', 'armada-hoffler-theme' );
					?>
				</a>
			</p>

			<?php
		elseif ( is_search() ) :
			?>

			<p>
				<?php esc_html_e( 'Your search generated no results. Please try a different search.', 'armada-hoffler-theme' ); ?>
			</p>

			<form role="search" method="get" id="search-form" class="search-form w-full mt-[1em]" action="<?php echo esc_url(home_url('/')); ?>">
				<label for="search-field" class="sr-only">Search for:</label>
				<input type="search" class="search-field" id="search-field" autofocus placeholder="Search" value="<?php echo get_search_query(); ?>" name="s">
				<button type="submit" class="search-submit">
					<span class="sr-only">Search</span>
					<svg xmlns="http://www.w3.org/2000/svg" width="33" height="35" viewBox="0 0 33 35" fill="none">
						<rect width="33" height="35" fill="#78BDDD"/>
						<path d="M10 17.2124H22.8571M22.8571 17.2124L16.8571 12M22.8571 17.2124L16.8571 22.2857" stroke="#002B48" stroke-width="2" stroke-linecap="round"/>
					</svg>
				</button>
			</form>

			<?php
		else :
			?>

			<p>
				<?php esc_html_e( 'No content matched your request.', 'armada-hoffler-theme' ); ?>
			</p>

			<form role="search" method="get" id="search-form" class="search-form w-full" action="<?php echo esc_url(home_url('/')); ?>">
				<label for="search-field" class="sr-only">Search for:</label>
				<input type="search" class="search-field" id="search-field" autofocus placeholder="Search" value="<?php echo get_search_query(); ?>" name="s">
				<button type="submit" class="search-submit">
					<span class="sr-only">Search</span>
					<svg xmlns="http://www.w3.org/2000/svg" width="33" height="35" viewBox="0 0 33 35" fill="none">
						<rect width="33" height="35" fill="#78BDDD"/>
						<path d="M10 17.2124H22.8571M22.8571 17.2124L16.8571 12M22.8571 17.2124L16.8571 22.2857" stroke="#002B48" stroke-width="2" stroke-linecap="round"/>
					</svg>
				</button>
			</form>

			<?php
		endif;
		?>
	</div><!-- .page-content -->

</section>
