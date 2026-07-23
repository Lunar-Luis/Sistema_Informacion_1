<?php
$pageTitle  = 'Inicio — Sistema de Información Escolar';
$breadcrumb = 'Inicio';
$active     = 'inicio';
require __DIR__ . '/includes/header.php';
?>

<div class="card-surface text-center">
    <h1 class="page-heading">Bienvenido al Sistema de Información Escolar</h1>
    <p class="page-subtitle">Gestión de domicilio, personas e inscripciones.</p>
    <img src="<?= url('imagenes/Logo_UDO.png') ?>" alt="Logo" style="max-width: 420px; width: 60%;" class="rounded my-3">
</div>

<div class="row g-3 mt-1">
    <div class="col-md-4">
        <div class="card-surface h-100">
            <h5><i class="bi bi-globe-americas text-primary"></i> Domicilio</h5>
            <p class="page-subtitle mb-2">División territorial: países, estados, municipios, parroquias y ciudades.</p>
            <a href="<?= url('Lista_Pais.php') ?>" class="btn btn-sm btn-primary">Ver países</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-surface h-100">
            <h5><i class="bi bi-people-fill text-primary"></i> Personas</h5>
            <p class="page-subtitle mb-2">Registro de personas, representantes, estudiantes y profesores.</p>
            <a href="<?= url('Consulta_Persona.php') ?>" class="btn btn-sm btn-primary">Ver personas</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-surface h-100">
            <h5><i class="bi bi-person-vcard text-primary"></i> Inscripción</h5>
            <p class="page-subtitle mb-2">Inscripciones, periodos escolares y años escolares.</p>
            <a href="<?= url('Lista_Inscripcion.php') ?>" class="btn btn-sm btn-primary">Ver inscripciones</a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
