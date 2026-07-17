<?php
    include "MODELO/connection.php";
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_editar'])) {
        if (!empty($_POST['nombre']) && !empty($_POST['especializacion']) && !empty($_POST['ventajas']) && !empty($_POST['unidad_especial']) && !empty($_POST['periodo_existencia'])) {
            
            $nombre = $_POST['nombre'];
            $especializacion = $_POST['especializacion'];
            $ventajas = $_POST['ventajas'];
            $unidad_especial = $_POST['unidad_especial'];
            $periodo_existencia = $_POST['periodo_existencia'];

            $sql_update = "UPDATE civilizaciones SET Nombre = '$nombre', Especializacion = '$especializacion', Ventajas = '$ventajas', Unidad_Especial = '$unidad_especial', Periodo_Existencia = '$periodo_existencia' WHERE ID = $id";
            $resultado = $conexion->query($sql_update);
            
            if($resultado){
                echo '<script>
                    Swal.fire({
                        title: "¡Actualizada!",
                        text: "Civilización editada correctamente.",
                        icon: "success",
                        background: "#1e293b",
                        color: "#f8fafc",
                        confirmButtonColor: "#3b82f6"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "index.php";
                        }
                    });
                </script>';
            }else{
                echo '<script>
                    Swal.fire({
                        title: "Error",
                        text: "Hubo un problema al editar la civilización.",
                        icon: "error",
                        background: "#1e293b",
                        color: "#f8fafc",
                        confirmButtonColor: "#ef4444"
                    });
                </script>';
            }
        } else {
            echo '<script>
                    Swal.fire({
                        title: "Atención",
                        text: "Por favor, rellena todos los campos.",
                        icon: "warning",
                        background: "#1e293b",
                        color: "#f8fafc",
                        confirmButtonColor: "#f59e0b"
                    });
                </script>';
        }
    }
?>