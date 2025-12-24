<?php
function pld_add_buttons_after_content($content) {
    if ( is_single() ) {
        $content .= '
        <div class="after-content-button-wrapper">
            <button class="pld-like" data-postid="'.get_the_ID().'" onclick="likes(event)" >Like </button>
        </div>';
    }
    return $content;
}
add_filter('the_content', 'pld_add_buttons_after_content');
