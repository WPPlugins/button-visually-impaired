<?php

add_action( 'widgets_init', function () {
	register_widget( '\\Bvi\\Core\\Widget' );
} );

add_action( 'plugins_loaded', function () {
	\Bvi\Core\Activate::getInstance()->activation();
} );