<?php

function assertContains(string $needle, string $haystack, string $message): void
{
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FALLO: {$message}\n");
        exit(1);
    }
}

$root = dirname(__DIR__);
$buscarTrabajador = file_get_contents($root . '/buscartrabajador.php');
$contratoIndividual = file_get_contents($root . '/contratoindividual.php');
$contratoIndividual = str_replace("\r\n", "\n", $contratoIndividual);
$contratosMasivos = file_get_contents($root . '/contratosmasivos.php');
$documentoMasivo = file_get_contents($root . '/JsFunctions/documentomasivo.js');
$controller = file_get_contents($root . '/php/controller.php');
$contratoPdfIndividual = file_get_contents($root . '/php/pdf/generarcontratoindividual.php');
$contratoPdfMasivo = file_get_contents($root . '/php/pdf/generarcontratomasivo.php');

assertContains('echo "</td>";', $buscarTrabajador, 'la tabla debe cerrar la celda de fecha');
assertContains("\$_SESSION['TRABAJADOR_ID'] = \$trabajador;", $contratoIndividual, 'el trabajador debe conservarse al completar su previsión');
assertContains("header(\"Location: buscartrabajador.php\");\n\texit;", $contratoIndividual, 'la redirección al selector no debe continuar renderizando el contrato');
assertContains('onclick="seleccionardomingo(this, checktodo1)"', $contratosMasivos, 'domingo debe poder seleccionarse directamente');
assertContains('onclick="seleccionardomingo(this, checktodo2)"', $contratosMasivos, 'domingo del turno de mañana debe poder seleccionarse');
assertContains('onclick="seleccionardomingo(this, checktodo3)"', $contratosMasivos, 'domingo del turno de tarde debe poder seleccionarse');
assertContains('onclick="seleccionardomingo(this, checktodo4)"', $contratosMasivos, 'domingo del turno de noche debe poder seleccionarse');
assertContains('function seleccionardomingo', $documentoMasivo, 'la selección de domingo debe activar la declaración legal');
assertContains('contratos.id = (select max(c2.id)', $controller, 'los trabajadores activos deben obtener su último contrato sin GROUP BY inválido');
assertContains("if (\$tituloPersonalizado !== '')", $contratoPdfIndividual, 'el contrato individual debe omitir títulos vacíos');
assertContains("cellspacing='0'", $contratoPdfIndividual, 'el contrato individual debe generar bordes simples');
assertContains("if (\$tituloPersonalizado !== '')", $contratoPdfMasivo, 'el contrato masivo debe omitir títulos vacíos');
assertContains("cellspacing='0'", $contratoPdfMasivo, 'el contrato masivo debe generar bordes simples');
assertContains('name="titulomatutino"', file_get_contents($root . '/contratoindividual.php'), 'el usuario debe poder titular el turno de mañana');
assertContains('name="titulotarde"', file_get_contents($root . '/contratosmasivos.php'), 'el usuario debe poder titular los turnos masivos');
assertContains('advertirTitulosTurnosVacios', file_get_contents($root . '/JsFunctions/contrato.js'), 'el contrato individual debe advertir títulos vacíos');
assertContains('advertirTitulosTurnosVacios', file_get_contents($root . '/JsFunctions/documentomasivo.js'), 'el contrato masivo debe advertir títulos vacíos');
assertContains('zona-geografica-panel', file_get_contents($root . '/contratoindividual.php'), 'la zona geográfica individual debe usar el diseño ordenado');
assertContains('zona-geografica-panel', file_get_contents($root . '/contratosmasivos.php'), 'la zona geográfica masiva debe usar el diseño ordenado');
assertContains('$comuna = (int) $_POST[\'id\']', file_get_contents($root . '/php/eliminar/zonacomuna.php'), 'la comuna debe eliminarse usando el ID recibido');
assertContains('limpiarzonasusuario', $controller, 'debe existir una limpieza de zonas temporales por usuario');
assertContains("limpiarzonasusuario(\$_SESSION['USER_ID'])", file_get_contents($root . '/php/pdf/confirmarcontrato.php'), 'el contrato individual debe limpiar sus zonas al confirmarse');
assertContains("limpiarzonasusuario(\$_SESSION['USER_ID'])", file_get_contents($root . '/php/pdf/confirmarcontratomasivo.php'), 'el contrato masivo debe limpiar sus zonas al confirmarse');

echo "OK: regresiones de contratos verificadas\n";
