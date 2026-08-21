<?php
/**
 * Fallback template: everything lives in dedicated portal pages,
 * so send visitors to the landing page.
 */
wp_safe_redirect( home_url( '/' ) );
exit;
