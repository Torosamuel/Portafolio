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
        $this->Cell(30,10,'CONSTANCIA DE INSCRIPCION',0,0,'C');
        $this->Ln(5);
    }

}


$pdf = new PDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','',12);
$pdf->Ln(10);
$pdf->MultiCell(190,8,"Quien suscribe, ".utf8_decode($_POST['nombre']).", titular de la cedula identidad V-".$_POST['ci'].", Coordinador(a) de Control de Estudio de la Univerdad Nacional Experimental de la Gran Caracas -UNEXCA.". $_POST['nucleo'] .".  certifica por medio de la presente, que el ciudadano(a), ".utf8_decode($_POST['estudiante']).", portador(a) de la cedula de identidad. V-".$_POST['ciestudiante'].", nacido(a) en ".$_POST['nacimiento']." en la fecha ".$_POST['fechaN'].", ha sido inscripto en esta institucion para cursar  el ".$_POST['trayecto']." en el PROGRAMA NACIONAL DE FORMACION EN ".utf8_decode($_POST['formacion']) .", en el turno ". $_POST['turno'] ." durante el periodo 2024-2025, previo cumplimiento de los requisitos exigidos en la normativa legal vigente.", 0, 'J',false ); //es estudiante en EL PROGRAMA NACIONAL DE FORMACION EN ".utf8_decode($_POST['formacion']) .", en el cual cursa el(a) en la Seccion ". $_POST['seccion'].", turno ". $_POST['turno'] .", durante el lapso correspondiente al semestre academico desde el  ".$_POST['inicio'].", hasta el ".$_POST['final'].""
$pdf->Ln(8);
$pdf->Cell(10);
$pdf->MultiCell(200,8,"La presente se entrega a peticion de la parte interesada para los fines que le convengan a los ".$_POST['entrega'] ,0, 'l',false,'C' );
$pdf->Ln(20);
$pdf->Cell(80);
$pdf->Cell(30,10,"Atentamente. ",0,0,'C' );
$pdf->Ln(20);
$pdf->SetFont('Arial','B',15);
$pdf->Cell(80);
$pdf->Cell(30,10, $_POST['completo'],0,0,'C');

$pdf->Ln(6);
$pdf->SetFont('Arial','',12);
$pdf->Cell(54);
$pdf->Cell(30,10, 'Coordinadora/o (E) de Control de Estudios',0,0);

$pdf->Ln(6);
$pdf->Cell(40);
$pdf->Cell(30,10, 'Universidad Nacional Experimental de la Gran Caracas',0,0);

$pdf->Ln(6);
$pdf->Cell(77);
$pdf->Cell(30,10, 'Nucleo '.$_POST['nucleo'],0,0);

$pdf->Ln(30);
$pdf->MultiCell(190,8, $_POST['direccion']." Telefonos: ".$_POST['tel'] ,0, 'J',false );

//.$_POST['estudiante'].", V-".$_POST['ciestudiante']." es estudiante regular de nuestra"
$pdf->Output();


	//para ver el archivo pdf generado en el navegador
		//echo "<script language='javascript'>window.open('PDF-descarga.pdf','_blank','');</script>";
		//exit;


?>