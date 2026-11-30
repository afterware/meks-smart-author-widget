<?php
$author = wp_insert_user( array(
    'user_login' => 'author_fixture', 'user_pass' => wp_generate_password(),
    'display_name' => 'Author Fixture', 'description' => 'Writes about city parks.',
) );
if ( is_wp_error( $author ) ) throw new RuntimeException( 'Could not create author.' );
$widget = new MKS_Author_Widget();
$args = array( 'before_widget' => '<aside>', 'after_widget' => '</aside>', 'before_title' => '<h2>', 'after_title' => '</h2>' );
ob_start();
$widget->widget( $args, array( 'author' => $author, 'display_avatar' => 0, 'link_to_name' => 1 ) );
$html = ob_get_clean();
foreach ( array( 'Author Fixture', 'Writes about city parks.', get_author_posts_url( $author ), 'View all posts' ) as $expected ) {
    if ( ! str_contains( $html, $expected ) ) throw new RuntimeException( 'The saved author selection did not render its profile and posts link.' );
}
echo "PASS selected WordPress author, biography and archive link\n";
