<?php
/**
 * Template Name: User Logout
 */
$_SESSION = array();
@session_destroy();
wp_safe_redirect( home_url( '/' ) );
exit;
