<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Civilizaciones</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-fluid py-5 px-lg-5">
        <h1 class="text-center mb-5 fw-bold" style="background: -webkit-linear-gradient(135deg, #60a5fa, #818cf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 3rem;">
            <i class="fa-solid fa-earth-americas me-3" style="-webkit-text-fill-color: #60a5fa;"></i>Civilizaciones de AOE2
        </h1>
        
        <div class="row g-5">
            <div class="col-lg-4 col-md-12">
                <form class="glass-card" method="POST">
                    <h3 class="text-center mb-4 text-white fw-bold">Nueva Civilización</h3>
                    <?php 
                        include "MODELO/connection.php";
                        include "CONTROLADOR/registro_civilizacion.php"; 
                        include "CONTROLADOR/eliminar_civilizacion.php"; 
                    ?>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="nombre" placeholder="Ej. Aztecas" maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="especializacion" class="form-label">Especialización</label>
                        <input type="text" class="form-control" name="especializacion" placeholder="Ej. Infantería">
                    </div>
                    <div class="mb-3">
                        <label for="ventajas" class="form-label">Ventajas</label>
                        <textarea class="form-control" name="ventajas" rows="3" placeholder="Ej. Aldeanos cargan +3 de recursos"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="unidad_especial" class="form-label">Unidad Especial</label>
                        <input type="text" class="form-control" name="unidad_especial" placeholder="Ej. Guerrero Águila">
                    </div>
                    <div class="mb-4">
                        <label for="periodo_existencia" class="form-label">Periodo de Existencia</label>
                        <input type="text" class="form-control" name="periodo_existencia" placeholder="Ej. 1325 - 1521">
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary" name="btn_registrar" value="ok">
                            <i class="fa-solid fa-plus me-2"></i> Registrar Imperio
                        </button>
                    </div>
                </form> 
            </div>
            
            <div class="col-lg-8 col-md-12">
                <div class="glass-card table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Especialización</th>
                                <th>Ventajas</th>
                                <th>Unidad Especial</th>
                                <th>Periodo</th>
                                <th class="text-center" style="width: 120px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                include "MODELO/connection.php";
                                $sql = $conexion->query("SELECT * FROM civilizaciones");
                                while($datos=$sql->fetch_object()){
                            ?>
                            <tr>
                                <td class="fw-bold text-white fs-5"><?= htmlspecialchars($datos->Nombre) ?></td>
                                <td>
                                    <span class="badge" style="background: rgba(96, 165, 250, 0.2); color: #93c5fd; border: 1px solid rgba(96,165,250,0.4); padding: 8px 12px; border-radius: 8px;">
                                        <?= htmlspecialchars($datos->Especializacion) ?>
                                    </span>
                                </td>
                                <td style="max-width: 250px; white-space: normal; color: #cbd5e1; font-size: 0.95rem;">
                                    <?= htmlspecialchars($datos->Ventajas) ?>
                                </td>
                                <td class="fw-semibold text-warning"><?= htmlspecialchars($datos->Unidad_Especial) ?></td>
                                <td class="text-muted"><small><i class="fa-regular fa-calendar me-1"></i> <?= htmlspecialchars($datos->Periodo_Existencia) ?></small></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="editar_civilizacion.php?id=<?= $datos->ID ?>" class="btn btn-warning btn-sm d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; padding: 0;" title="Editar">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                        <a href="index.php?id=<?= $datos->ID ?>&btn_eliminar=ok" class="btn btn-danger btn-sm d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; padding: 0;" title="Eliminar">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php   }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>