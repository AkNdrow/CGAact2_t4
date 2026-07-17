    <?php
        include "MODELO/connection.php";
        $id = $_GET["id"];
        $sql = $conexion->query("SELECT * FROM civilizaciones WHERE ID = $id");
    ?>

    <!DOCTYPE html>
    <html lang="es" data-bs-theme="dark">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar Civilización</title>
        
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 100vh;">
            <form class="glass-card" style="width: 100%; max-width: 550px;" method="POST">
                <h3 class="text-center text-white mb-5 fw-bold">
                    <i class="fa-solid fa-pen-to-square me-3" style="color: #60a5fa;"></i>Editar Civilización
                </h3>
                <?php
                include "CONTROLADOR/editar_civilizacion_ctrl.php";
                    while($datos=$sql->fetch_object()){ ?>
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($datos->Nombre) ?>" maxlength="100">
                </div>
                <div class="mb-3">
                    <label for="especializacion" class="form-label">Especialización</label>
                    <input type="text" class="form-control" name="especializacion" value="<?= htmlspecialchars($datos->Especializacion) ?>">
                </div>
                <div class="mb-3">
                    <label for="ventajas" class="form-label">Ventajas</label>
                    <textarea class="form-control" name="ventajas" rows="4"><?= htmlspecialchars($datos->Ventajas) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="unidad_especial" class="form-label">Unidad Especial</label>
                    <input type="text" class="form-control" name="unidad_especial" value="<?= htmlspecialchars($datos->Unidad_Especial) ?>">
                </div>
                <div class="mb-5">
                    <label for="periodo_existencia" class="form-label">Periodo de Existencia</label>
                    <input type="text" class="form-control" name="periodo_existencia" value="<?= htmlspecialchars($datos->Periodo_Existencia) ?>">
                </div>
                <?php } ?>
                <div class="d-flex justify-content-between gap-3 mt-4">
                    <a class="btn btn-secondary w-50" href="index.php">
                        <i class="fa-solid fa-arrow-left me-2"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary w-50" name="btn_editar" value="ok">
                        <i class="fa-solid fa-save me-2"></i> Guardar Cambios
                    </button>
                </div>
            </form> 
        </div>
            
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
    </html>