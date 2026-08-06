<?php
include('fpdf/fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','',7);
        $this->Cell(80);
        $this->Cell(30,10,'REPUBLICA BOLIVARIANA DE VENEZUELA',0,0,'C');
        $this->Ln(4);
        $this->SetFont('Arial','',7);
        $this->Cell(80);
        $this->Cell(30,10,'MINISTERIO DEL PODER POPULAR PARA LA EDUCACION UNIVERSITARIA',0,0,'C');
        $this->Ln(4);
        $this->SetFont('Arial','',7);
        $this->Cell(80);
        $this->Cell(30,10,'UNIVERSIDAD NACIONAL EXPERIMENTAL DE LA GRAN CARACAS - UNEXCA',0,0,'C');
        $this->Ln(4);
        $this->Cell(80);
        $this->Cell(30,10,'SECRETARIA- DIRECCION GENERAL DE CONTROL DE ESTUDIOS',0,0,'C');
        $this->Ln(15);
    }

 // Tabla simple

 function BasicTable($header)
 {
    // Colores, ancho de línea y fuente en negrita
    $this->SetFillColor(255,0,0);
    $this->SetTextColor(255);

    // Cabecera
    $w = array(40, 40, 40, 40);
    for($i=0;$i<count($header);$i++)
    
    $this->Cell($w[$i],7,$header[$i],1,0,'C',true);
    $this->Ln();
    
    // Restauración de colores y fuentes
    $this->SetFillColor(224,235,255);
    $this->SetTextColor(0);
    $this->SetFont('');
 }

}

// Crear la conexión directamente aquí
try {
    $conexion = new PDO("mysql:host=localhost;dbname=bd-sigu", "root", "");
    $conexion->exec("set names utf8");
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// Verificar si la consulta fue exitosa
if (!$conexion) {
    die("Error al conectar a la base de datos.");
}

// Realizar la consulta
$consulta = "SELECT * FROM estudiante";
$resultado = $conexion->query($consulta);

// Verificar si la consulta fue exitosa
if (!$resultado) {
    die("Error en la consulta: " . $conexion->errorInfo()[2]);
}


$pdf = new PDF();
// Títulos de las columnas
$header = array('CI','Apellido','Nombre', 'Correo');

$pdf->SetFont('Arial','B',9);
$pdf->AddPage();
$pdf->Cell(30,10,'NUCLEO: '.$_POST['nucleo'],0,0,'C');
$pdf->Cell(50);
$pdf->Cell(30,10,'SECCION: 20111',0,0,'C');
$pdf->Cell(30);
$pdf->Cell(30,10,'PERIODO: 2024-2025 ',0,0,'C');
$pdf->Ln(8);
$pdf->Cell(62,10,'PROGRAMA: '.utf8_decode($_POST['formacion']),0,0,'C');
$pdf->Cell(96);
$pdf->Cell(-5,10,'TURNO: '.$_POST['turno'],0,0,'C');
$pdf->Ln(12);
$pdf->Cell(7);
$pdf->SetFont('Arial','',14);

$pdf->BasicTable($header);

while($row = $resultado->fetch(PDO::FETCH_ASSOC)) {
    $pdf->Cell(7);
    $pdf->Cell(40,10,$row['ci'], 1 ,0,'C', 0);
    $pdf->Cell(40,10,$row['apellido'], 1 ,0,'C', 0);
    $pdf->Cell(40,10,$row['nombre'], 1 ,0,'C', 0);
    $pdf->Cell(40,10,$row['email'], 1 ,1,'C', 0);
}
$pdf->Output();

?>