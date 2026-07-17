<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_registrar'])) {
        if (!empty($_POST['nombre']) && !empty($_POST['especializacion']) && !empty($_POST['ventajas']) && !empty($_POST['unidad_especial']) && !empty($_POST['periodo_existencia'])) {
            
            $nombre = $_POST['nombre'];
            $especializacion = $_POST['especializacion'];
            $ventajas = $_POST['ventajas'];
            $unidad_especial = $_POST['unidad_especial'];
            $periodo_existencia = $_POST['periodo_existencia'];

            $sql = "INSERT INTO civilizaciones (Nombre, Especializacion, Ventajas, Unidad_Especial, Periodo_Existencia) VALUES ('$nombre', '$especializacion', '$ventajas', '$unidad_especial', '$periodo_existencia')";
            $resultado = $conexion->query($sql);
            
            if($resultado){
                echo '<script>
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Civilización registrada correctamente.",
                        icon: "success",
                        background: "#1e293b",
                        color: "#f8fafc",
                        confirmButtonColor: "#3b82f6"
                    }).then(() => {
                        window.location.href = "index.php";
                    });
                </script>';
            }else{
                echo '<script>
                    Swal.fire({
                        title: "Error",
                        text: "Hubo un problema al registrar la civilización.",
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