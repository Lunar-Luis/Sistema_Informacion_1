<?php
/**
 * Cabecera y layout compartido (sidebar + topbar).
 *
 * Variables opcionales que la página puede definir ANTES de incluir este
 * archivo:
 *   $pageTitle     -> título de la pestaña y del breadcrumb (string)
 *   $breadcrumb    -> ruta mostrada en la barra superior, ej. "Domicilio / Países"
 *   $active        -> identificador del módulo activo para resaltar el menú
 *   $topbarAction  -> HTML opcional (p. ej. un botón "Agregar") en la barra superior
 */
require_once __DIR__ . '/../config/config.php';

$pageTitle    = $pageTitle    ?? 'Sistema de Información';
$breadcrumb   = $breadcrumb   ?? $pageTitle;
$active       = $active       ?? '';
$topbarAction = $topbarAction ?? '';

/** Devuelve 'active' si $key coincide con el módulo activo. */
$isActive = fn(string $key): string => $active === $key ? ' active' : '';

/** Grupos del menú y si alguno de sus hijos está activo (para abrir el collapse). */
$domicilioKeys  = ['pais', 'estados', 'municipios', 'parroquias', 'ciudad'];
$personasKeys   = ['personas', 'padres', 'estudiantes', 'profesores'];
$inscripcionKeys = ['inscripcion', 'periodo', 'anio'];
$openIf = fn(array $keys): string => in_array($active, $keys, true) ? ' show' : '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= url('diseño/style.css') ?>">
</head>

<body>
    <div class="app-shell">
        <!-- ===================== Sidebar ===================== -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="bi bi-mortarboard-fill"></i>
                <span>Sistema Escolar</span>
            </div>
            <nav class="sidebar-nav">
                <a class="nav-link<?= $isActive('inicio') ?>" href="<?= url('index.php') ?>">
                    <i class="bi bi-house-door-fill"></i> Inicio
                </a>

                <button class="nav-group-toggle<?= $openIf($domicilioKeys) ? '' : ' collapsed' ?>" data-bs-toggle="collapse" data-bs-target="#menuDomicilio" aria-expanded="<?= $openIf($domicilioKeys) ? 'true' : 'false' ?>">
                    <span><i class="bi bi-globe-americas"></i> Domicilio</span>
                    <i class="bi bi-chevron-down chevron"></i>
                </button>
                <div class="collapse<?= $openIf($domicilioKeys) ?>" id="menuDomicilio">
                    <div class="nav-group">
                        <a class="nav-link<?= $isActive('pais') ?>" href="<?= url('Lista_Pais.php') ?>">País</a>
                        <a class="nav-link<?= $isActive('estados') ?>" href="<?= url('Lista_Estados.php') ?>">Estados</a>
                        <a class="nav-link<?= $isActive('municipios') ?>" href="<?= url('Lista_Municipios.php') ?>">Municipios</a>
                        <a class="nav-link<?= $isActive('parroquias') ?>" href="<?= url('Lista_Parroquias.php') ?>">Parroquias</a>
                        <a class="nav-link<?= $isActive('ciudad') ?>" href="<?= url('Lista_Ciudad.php') ?>">Ciudad</a>
                    </div>
                </div>

                <button class="nav-group-toggle<?= $openIf($personasKeys) ? '' : ' collapsed' ?>" data-bs-toggle="collapse" data-bs-target="#menuPersonas" aria-expanded="<?= $openIf($personasKeys) ? 'true' : 'false' ?>">
                    <span><i class="bi bi-people-fill"></i> Personas</span>
                    <i class="bi bi-chevron-down chevron"></i>
                </button>
                <div class="collapse<?= $openIf($personasKeys) ?>" id="menuPersonas">
                    <div class="nav-group">
                        <a class="nav-link<?= $isActive('personas') ?>" href="<?= url('Consulta_Persona.php') ?>">Personas</a>
                        <a class="nav-link<?= $isActive('padres') ?>" href="<?= url('Lista_Padres.php') ?>">Padres / Representantes</a>
                        <a class="nav-link<?= $isActive('estudiantes') ?>" href="<?= url('Lista_Estudiante.php') ?>">Estudiantes</a>
                        <a class="nav-link<?= $isActive('profesores') ?>" href="<?= url('Lista_Profesor.php') ?>">Profesores</a>
                    </div>
                </div>

                <button class="nav-group-toggle<?= $openIf($inscripcionKeys) ? '' : ' collapsed' ?>" data-bs-toggle="collapse" data-bs-target="#menuInscripcion" aria-expanded="<?= $openIf($inscripcionKeys) ? 'true' : 'false' ?>">
                    <span><i class="bi bi-person-vcard"></i> Inscripción</span>
                    <i class="bi bi-chevron-down chevron"></i>
                </button>
                <div class="collapse<?= $openIf($inscripcionKeys) ?>" id="menuInscripcion">
                    <div class="nav-group">
                        <a class="nav-link<?= $isActive('inscripcion') ?>" href="<?= url('Lista_Inscripcion.php') ?>">Inscripción</a>
                        <a class="nav-link<?= $isActive('periodo') ?>" href="<?= url('Lista_PeriodoEscolar.php') ?>">Periodo Escolar</a>
                        <a class="nav-link<?= $isActive('anio') ?>" href="<?= url('Lista_Anio.php') ?>">Año Escolar</a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- ===================== Contenido ===================== -->
        <div class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="btn-menu" id="toggleSidebar" aria-label="Menú">
                        <i class="bi bi-list"></i>
                    </button>
                    <span class="breadcrumb-text"><?= e($breadcrumb) ?></span>
                </div>
                <div class="topbar-right">
                    <?= $topbarAction ?>
                </div>
            </header>

            <main class="content-area">
