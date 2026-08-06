<?php
include('fpdf/fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',7);
        $this->Cell(20);
        $this->Cell(30,10,'REPUBLICA BOLIVARIANA DE VENEZUELA',0,0,'C');
        $this->Ln(4);
        $this->SetFont('Arial','B',7);
        $this->Cell(20);
        $this->Cell(30,10,'UNIVERSIDAD NACIONAL EXPERIMENTAL',0,0,'C');
        $this->Ln(4);
        $this->SetFont('Arial','B',7);
        $this->Cell(17);
        $this->Cell(30,10,'DE "LA GRAN CARACAS"  (UNEXCA)',0,0,'C');
        $this->Ln(4);
        $this->Cell(16);
        $this->Cell(30,10,'HACIA LA UNIVERSIDAD COMUNAL',0,0,'C');
        $this->Ln(25);


        $this->SetFont('Arial','B',15);
        $this->Cell(80);
        $this->Cell(30,10,'CONSTANCIA DE TRABAJO',0,0,'C');
        $this->Ln(5);
    }

}


$pdf = new PDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','',12);
$pdf->Ln(10);
$pdf->MultiCell(190,8,"Quien suscribe, ".utf8_decode($_POST['nombre']).", titular de la cedula identidad V-".$_POST['ci'].", Rector(a) de Control de Estudio de la Univerdad Nacional Experimental de la Gran Caracas -UNEXCA.". $_POST['nucleo'] .". Hace constar por medio de la presente, que el ciudadano(a), ".utf8_decode($_POST['trabajador']).", portador(a) de la cedula de identidad. V-".$_POST['citrabajador'].", es Trabajador de la Universidad Nacional Experimental de la Gran Caracas, ejerciendo el cargo de  ".utf8_decode($_POST['cargo']) . ", que ejerce el turno ". $_POST['turno'] .", durante el lapso correspondiente academico desde el  ".$_POST['inicio'].", hasta el ".$_POST['final']."", 0, 'J',false );
$pdf->Ln(8);
$pdf->MultiCell(200,8,"el/a Ciudadano/a ".$_POST['trabajador']." ha demostrado puntualidad, honestidad y responsabilidad en las labores encomendadas." ,0, 'l',false,'C' );
$pdf->Ln(8);
$pdf->MultiCell(200,8,"Se expide el presente certificado a solicitud de la de parte interesada para los tramites legales que se estimen convenientes.",0, 'l',false,'C');
$pdf->Ln(8);
$pdf->MultiCell(200,8,"Caracas a los treinta (30) dias del mes de abril de 2024 en Caracas ".$_POST["expedicion"],0, 'l',false,'C');
$pdf->Ln(20);
$pdf->Cell(80);
$pdf->Cell(30,10,"Atentamente. ",0,0,'C' );
$pdf->Ln(20);
$pdf->SetFont('Arial','B',15);
$pdf->Cell(80);
$pdf->Cell(30,10, $_POST['completo'],0,0,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','',12);
$pdf->Cell(65);
$pdf->Cell(30,10, 'Rector/a de Control de Estudios',0,0);

$pdf->Ln(6);
$pdf->Cell(40);
$pdf->Cell(30,10, 'Universidad Nacional Experimental de la Gran Caracas',0,0);

$pdf->Ln(6);
$pdf->Cell(77);
$pdf->Cell(30,10, 'Nucleo '.$_POST['nucleo'],0,0);

$pdf->Ln(25);
$pdf->MultiCell(190,8, $_POST['direccion']." Telefonos: ".$_POST['tel'] ,0, 'J',false );


$pdf->Output();


	//para ver el archivo pdf generado en el navegador
		//echo "<script language='javascript'>window.open('PDF-descarga.pdf','_blank','');</script>";
		//exit;


?>