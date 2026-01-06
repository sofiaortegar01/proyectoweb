session_start();
require_once("../config/conexion.php");

$correo = $_POST['correo'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$correo]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['id_usuario'] = $user['id_usuario'];
    $_SESSION['rol'] = $user['id_rol'];

    header("Location: ../views/dashboard_alumno.php");
    exit();
} else {
    echo "❌ Correo o contraseña incorrectos";
}
