<?php
 /*$host = "localhost";
  $usuario = "root";
  $password = "";
  
  $bd = "registro";

$connect = mysqli_connect($host, $usuario, $password);

//hacemos llamado al imput del formulario

$nombre      = trim($_POST['nombre']);
$apellidos   =trim($_POST['apellidos']);
$email       =trim($_POST['email']);
$telefono    =trim($_POST['telefono']);

//como llega el mensaje

$mensaje  = "este mensaje fue enviado por" .$nombre .",\r\n";
$mensaje  .= "su email es:" .$email .",\r\n";
$mensaje  .= "mensaje" .$_POST['mensaje'] .",\r\n";
$mensaje  . "enviado desde" .$asunto .",\r\n";
$mensaje  .= "enviado el:" .date('d/m/y,', time());

$para = "grajalesandrea89@gmail.com";
$asunto = 'este email fue enviado desde la web';

//funcion mail

mail($para, $asunto, utf8_decode ($mensaje), $header);

//redireccion al enviar el formulario
header('location:index.html');


mysqli_select_db($connect, $bd);

return $connect;

$sql = "INSERT INTO registro ( nombre, apellidos,  email, telefono) 
            VALUES ('$nombre', '$apellidos', '$email', '$telefono')";
    
$query = mysqli_query($con, $sql);

if($query){
    Header("location:formulario.html");
};





if(isset($_POST['submit'])){
    if(empty($nombre)){
        echo "<p class='error'>* Agrega tu nombre </P>";
    } else{
        if(strlen($nombre)> 15) {
            echo  "<p class='error'>* El nombre es muy largo</P>";
        }
    }
   
    if(empty($apellidos)){
        echo "<p class='error'>* Agrega tus apellidos</P>";
    }
    if(empty($email)){
        echo "<p class='error'>* Agrega tu correo</P>";
    } else{
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            echo  "<p class='error'>* El correo es invalido</P>";
        }
    }
}*/

// Conexión a la base de datos
$host     = "localhost";
$usuario  = "root";
$password = "";
$bd       = "userregistro";

$connect = mysqli_connect($host, $usuario, $password, $bd);

// Validar si la conexión fue exitosa
if (!$connect) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener y limpiar datos del formulario
$nombre    = trim($_POST['nombre']);
$apellidos = trim($_POST['apellidos']);
$email     = trim($_POST['email']);
$telefono  = trim($_POST['telefono']);
$mensaje   = trim($_POST['mensaje']);



// Validación de campos
$errores = [];

if (empty($nombre)) {
    $errores[] = "* Agrega tu nombre";
} elseif (strlen($nombre) > 15) {
    $errores[] = "* El nombre es muy largo";
}

if (empty($apellidos)) {
    $errores[] = "* Agrega tus apellidos";
}

if (empty($email)) {
    $errores[] = "* Agrega tu correo";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "* El correo es inválido";
}

if (!empty($errores)) {
    foreach ($errores as $error) {
        echo "<p class='error'>$error</p>";
    }
    exit(); // Detiene el script si hay errores
}

$asunto    = "Este email fue enviado desde la web";

// Construir el cuerpo del correo
$mensaje_correo  = "Este mensaje fue enviado por: $nombre,\r\n";
$mensaje_correo .= "Su email es: $email,\r\n";
$mensaje_correo .= "Mensaje: $mensaje,\r\n";
$mensaje_correo .= "Enviado desde: $asunto,\r\n";
$mensaje_correo .= "Enviado el: " . date('d/m/y', time());

// Encabezado del correo
$header  = "From: $email\r\n";
$header .= "Reply-To: $email\r\n";
$header .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Enviar correo
$para = "grajalesandrea89@gmail.com";
//$correo_enviado = mail($para, $asunto, utf8_decode($mensaje_correo), $header);
$correo_enviado = true; //simular que se envio

// Insertar datos en la base de datos
$sql = "INSERT INTO userregistro(nombre, apellidos, email, telefono, mensaje) 
        VALUES ('$nombre', '$apellidos', '$email', '$telefono', '$mensaje')";

$query = mysqli_query($connect, $sql);

// Redireccionar si todo fue exitoso
if ($correo_enviado && $query) {
    header("Location: formulario.html");
    exit();
} else {
    echo "<p class='error'>Hubo un error al enviar el correo o al guardar los datos.</p>";
}
?>





?>