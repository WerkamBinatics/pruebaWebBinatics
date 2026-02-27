<?php
if (!defined('ABSPATH')) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav id="navbar">
  <div class="nav-inner">
    <a href="#" class="nav-logo" onclick="showPage('home')">
      <div class="nav-logo-mark">01</div>
      <span class="nav-logo-text">Binatics</span>
    </a>
    <ul class="nav-menu">
      <li><a href="#" onclick="showPage('home')">Inicio</a></li>
      <li class="nav-dropdown">
        <a href="#">Servicios</a>
        <div class="nav-dropdown-menu">
          <a href="#" onclick="showPage('servicios-consultoria')"><span class="dd-icon">🔍</span> Consultoría TI</a>
          <a href="#" onclick="showPage('servicios-desarrollo')"><span class="dd-icon">💻</span> Desarrollo Web y Apps</a>
          <a href="#" onclick="showPage('servicios-arquitectura')"><span class="dd-icon">🏗️</span> Arquitectura de Sistemas</a>
          <a href="#" onclick="showPage('servicios-soporte')"><span class="dd-icon">🛡️</span> Mantenimiento y Soporte</a>
        </div>
      </li>
      <li><a href="#" onclick="showPage('proyectos')">Proyectos</a></li>
      <li><a href="#" onclick="showPage('sobre-nosotros')">Sobre Nosotros</a></li>
      <li><a href="#" onclick="showPage('blog')">Blog</a></li>
    </ul>
    <a href="#" class="btn btn-primary nav-cta" onclick="showPage('contacto')">Solicitar presupuesto</a>
    <button class="nav-hamburger" onclick="toggleMobileMenu()" aria-label="Menú">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-menu-close" onclick="toggleMobileMenu()">✕</button>
  <ul>
    <li><a href="#" onclick="showPage('home');toggleMobileMenu()">Inicio</a></li>
    <li><a href="#" onclick="showPage('servicios-consultoria');toggleMobileMenu()">Consultoría TI</a></li>
    <li><a href="#" onclick="showPage('servicios-desarrollo');toggleMobileMenu()">Desarrollo Web y Apps</a></li>
    <li><a href="#" onclick="showPage('servicios-arquitectura');toggleMobileMenu()">Arquitectura de Sistemas</a></li>
    <li><a href="#" onclick="showPage('servicios-soporte');toggleMobileMenu()">Mantenimiento y Soporte</a></li>
    <li><a href="#" onclick="showPage('proyectos');toggleMobileMenu()">Proyectos</a></li>
    <li><a href="#" onclick="showPage('sobre-nosotros');toggleMobileMenu()">Sobre Nosotros</a></li>
    <li><a href="#" onclick="showPage('blog');toggleMobileMenu()">Blog</a></li>
  </ul>
  <a href="#" class="btn btn-primary" onclick="showPage('contacto');toggleMobileMenu()">Solicitar presupuesto</a>
</div>
<main id="site-content">
