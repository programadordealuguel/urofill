<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset=UTF-8 />
	<meta content="IE=edge" http-equiv="X-UA-Compatible">
	<meta content="chrome=1" http-equiv="X-UA-Compatible">
	<meta content="width=device-width,initial-scale=1.0" name="viewport">
	<meta content="origin" name="referrer">
	<meta name=author content="Elton Disner">
	<meta name=designer content="Elton Disner">
	<?php //change_speech();?>

	<!--Development and programming by | Elton Disner-->
	<?php wp_head();?>
</head>

<body itemscope itemtype="https://schema.org/WebPage" <?php body_class(); ?>>
	<code id="top"><?php before_body(); ?></code>
	<?php get_sidebar('header'); ?>
	<div id="page" class="">
		<?php if (!is_front_page() ) : get_sidebar('title'); endif;?>
