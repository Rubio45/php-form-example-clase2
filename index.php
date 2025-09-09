<?php
// Procesar datos del formulario si se envió
$nombre = "";
$edad = "";
$peso = "";
$altura = "";
$imc = 0;
$saludo = "";

if ($_POST) {
    $nombre = $_POST['nombre'] ?? "";
    $edad = $_POST['edad'] ?? "";
    $peso = $_POST['peso'] ?? "";
    $altura = $_POST['altura'] ?? "";
    
    if ($nombre && $edad) {
        $saludo = saludar($nombre);
    }
    
    if ($peso && $altura) {
        $imc = calcularIMC($peso, $altura);
    }
}


// funciones
function saludar($nombre){
    return "Hola $nombre, Bienvenido a PHP!";
}

function calcularIMC($peso, $altura){
    return $peso / ($altura * $altura);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplo de php</title>
</head>
<body>
    <h1>Formulario de Datos Personales</h1>

    <div>
        <h2>Ingrese sus datos</h2>
        <form action="" method="POST" style="background-color: #f9f9f9; padding: 20px; border-radius: 5px;">
            <div style="margin-bottom: 15px;">
                <label for="nombre"><strong>Nombre:</strong></label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required style="width: 200px; padding: 5px; margin-left: 10px;" />
            </div>
            <div style="margin-bottom: 15px;">
                <label for="edad"><strong>Edad:</strong></label>
                <input type="number" id="edad" name="edad" value="<?php echo htmlspecialchars($edad); ?>" min="1" max="120" required style="width: 200px; padding: 5px; margin-left: 10px;" />
            </div>
            <div style="margin-bottom: 15px;">
                <label for="peso"><strong>Peso (kg):</strong></label>
                <input type="number" id="peso" name="peso" value="<?php echo htmlspecialchars($peso); ?>" step="0.1" min="1" max="500" required style="width: 200px; padding: 5px; margin-left: 10px;" />
            </div>
            <div style="margin-bottom: 15px;">
                <label for="altura"><strong>Altura (m):</strong></label>
                <input type="number" id="altura" name="altura" value="<?php echo htmlspecialchars($altura); ?>" step="0.01" min="0.5" max="3" required style="width: 200px; padding: 5px; margin-left: 10px;" />
            </div>
            <div>
                <button type="submit" style="background-color: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Calcular IMC</button>
            </div>
        </form>
    </div>

    <?php if ($saludo): ?>
    <div style="background-color: #e8f5e8; padding: 15px; margin: 10px 0; border-radius: 5px;">
        <h2><?php echo $saludo; ?></h2>
        <p><strong>Edad:</strong> <?php echo $edad; ?> años</p>
    </div>
    <?php endif; ?>

    <?php if ($imc > 0): ?>
    <div style="background-color: #e8f4fd; padding: 15px; margin: 10px 0; border-radius: 5px;">
        <h3>Resultado del IMC</h3>
        <p><strong>Su índice de masa corporal es:</strong> <?php echo number_format($imc, 2); ?></p>
        <p><strong>Peso:</strong> <?php echo $peso; ?> kg</p>
        <p><strong>Altura:</strong> <?php echo $altura; ?> m</p>
    </div>
    <?php endif; ?>

</body>
</html>