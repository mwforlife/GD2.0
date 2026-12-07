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

assertContains('echo "</td>";', $buscarTrabajador, 'la tabla debe cerrar la celda de fecha');
assertContains("\$_SESSION['TRABAJADOR_ID'] = \$trabajador;", $contratoIndividual, 'el trabajador debe conservarse al completar su previsión');
assertContains("header(\"Location: buscartrabajador.php\");\n\texit;", $contratoIndividual, 'la redirección al selector no debe continuar renderizando el contrato');
assertContains('onclick="seleccionardomingo(this, checktodo1)"', $contratosMasivos, 'domingo debe poder seleccionarse directamente');
assertContains('onclick="seleccionardomingo(this, checktodo2)"', $contratosMasivos, 'domingo del turno de mañana debe poder seleccionarse');
assertContains('onclick="seleccionardomingo(this, checktodo3)"', $contratosMasivos, 'domingo del turno de tarde debe poder seleccionarse');
assertContains('onclick="seleccionardomingo(this, checktodo4)"', $contratosMasivos, 'domingo del turno de noche debe poder seleccionarse');
assertContains('function seleccionardomingo', $documentoMasivo, 'la selección de domingo debe activar la declaración legal');
assertContains('contratos.id = (select max(c2.id)', $controller, 'los trabajadores activos deben obtener su último contrato sin GROUP BY inválido');

echo "OK: regresiones de contratos verificadas\n";
