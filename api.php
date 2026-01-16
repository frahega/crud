<?php
// ... conexión igual a la anterior ...
$host = "localhost"; $user = "root"; $pass = ""; $db = "sari";
$conn = new mysqli($host, $user, $pass, $db);
$data = json_decode(file_get_contents("php://input"), true);
$accion = $_GET['accion'] ?? '';

// LEER
if ($accion == 'leer') {
    $res = $conn->query("SELECT * FROM usuarios ORDER BY codigo DESC");
    echo json_encode($res->fetch_all(MYSQLI_ASSOC));
}

if ($accion == 'clientes') {
    $res = $conn->query("SELECT codcliente, nomcliente FROM clientes ORDER BY nomcliente ASC");
    echo json_encode($res->fetch_all(MYSQLI_ASSOC));
}

// CREAR O ACTUALIZAR
if ($accion == 'guardar') {
    $id = $data['id'] ?? null;
    $usuario = $data['usuario'];
    $nombre  = $data['nombre'];
    $cedula  = $data['cedula'];
    $correo  = $data['correo'];
    $cargo   = $data['cargo'];
    $codigo  = $data['codigo'];
    $tipo    = $data['tipo'];
    $cliente = $data['cliente'];
    $inspecciones = $data['inspecciones'];
    
    if ($id) {
        // Actualizar: Solo encripta si se envió una clave nueva
        $sql = "UPDATE usuarios SET usuario='$usuario', 
                                    nombre='$nombre', 
                                    cedula='$cedula',
                                    correo='$correo',
                                    cargo='$cargo',
                                    codigo='$codigo',
                                    tipo='$tipo',
                                    cliente='$cliente',
                                    inspecciones='$inspecciones'";
        if (!empty($data['clave'])) {
            $clave = password_hash($clave, PASSWORD_DEFAULT);
            $sql .= ", clave='$clave'";
        }
        $sql .= " WHERE id=$id";
    } else {
        // Crear nuevo
        $clave = password_hash($clave, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios 
        (
            usuario, 
            nombre, 
            cedula, 
            correo, 
            clave,
            cargo,
            codigo,
            tipo,
            cliente,
            inspecciones
        ) 
            VALUES 
        (
            '$usuario', 
            '$nombre', 
            '$cedula', 
            '$correo', 
            '$clave',
            '$cargo',
            '$codigo',
            '$tipo',
            '$cliente',
            '$inspecciones'
        )";
    }
    
    $conn->query($sql);
    echo json_encode(["status" => "ok"]);
}

// BORRAR
if ($accion == 'borrar') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM usuarios WHERE id = $id");
    echo json_encode(["status" => "ok"]);
}
$conn->close();
?>