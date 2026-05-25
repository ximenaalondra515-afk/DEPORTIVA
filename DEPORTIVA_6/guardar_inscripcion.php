<?php
// Verifica si el botón fue presionado
if(isset($_POST['enviar_inscripcion'])){
    // 1. Recoger datos del formulario
    $nombre = $_POST['nombre_completo'];
    $edad = $_POST['edad'];
    $curso = $_POST['curso_inscrito'];
    $fecha_curso = $_POST['fecha_curso'];
    $fecha_registro = $_POST['fecha_registro'];

    // 2. Datos de conexión a MariaDB (localhost)
    $servidor = "localhost"; // Servidor 
    $usuario_db = "root"; // Usuario en XAMPP
    $contrasena_db = ""; // Contraseña 
    $nombre_db = "deportiva_db"; // Nombre de la base de datos que creaste

    // 3. Establecer conexión con MariaDB usando MySQLi
    $conexion = new mysqli($servidor, $usuario_db, $contrasena_db, $nombre_db);

    // 4. Verificar si hay errores de conexión
    if($conexion->connect_error){
        die("Error de conexión: " . $conexion->connect_error);
    }

    // 5. Preparar la consulta SQL para evitar inyecciones SQL (IMPORTANTE)
    $consulta = $conexion->prepare("INSERT INTO inscripciones (nombre_completo, edad, curso_inscrito, fecha_curso, fecha_registro) VALUES (?, ?, ?, ?, ?)");
    $consulta->bind_param("sisss", $nombre, $edad, $curso, $fecha_curso, $fecha_registro);
    // Explicación de bind_param:
    // "sisss" = tipos de datos: s=string, i=integer, s=string, s=string, s=string

    // 6. Ejecutar la consulta y verificar resultado
    if($consulta->execute()){
        echo "<script>
                alert('Inscripción guardada exitosamente!');
                window.location.href = 'index.html'; // Redirige al formulario (cambia por tu archivo HTML)
              </script>";
    } else {
        echo "<script>
                alert('Error al guardar la inscripción: " . $consulta->error . "');
                window.location.href = 'index.html'; // Redirige al formulario
              </script>";
    }

    // 7. Cerrar conexión y consulta
    $consulta->close();
    $conexion->close();
} else {
    // Si alguien intenta acceder directamente al archivo PHP
    echo "<script>
            alert('Acceso no permitido. Debes llenar el formulario.');
            window.location.href = 'index.html';
          </script>";
}
?>