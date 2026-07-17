<?php
    include "MODELO/connection.php";
    if (isset($_GET['btn_eliminar']) && !empty($_GET['id'])) {
        
        $id = $_GET["id"];
        $sql_delete = $conexion->query("DELETE FROM civilizaciones WHERE ID = $id");
        
        if($sql_delete){
            echo '<script>
                Swal.fire({
                    title: "¡Eliminada!",
                    text: "Civilización eliminada correctamente.",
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
                    text: "Hubo un problema al eliminar la civilización.",
                    icon: "error",
                    background: "#1e293b",
                    color: "#f8fafc",
                    confirmButtonColor: "#ef4444"
                });
            </script>';
        }
    }
?>