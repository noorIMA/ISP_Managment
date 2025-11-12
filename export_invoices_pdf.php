<?php
ob_start();
require('fpdf/fpdf.php');
include 'config.php';

$search = $_GET['search_customer'] ?? '';
$filter_status = $_GET['filter_status'] ?? '';
$filter_month = $_GET['filter_month'] ?? '';

class PDF extends FPDF {
    public $colWidths = [];

    function HeaderRow($headers){
        $this->SetFont('Arial','B',10);
        foreach ($headers as $i => $header) {
            $this->Cell($this->colWidths[$i],8,iconv('UTF-8','windows-1256',$header),1,0,'C');
        }
        $this->Ln();
    }

    function Footer(){
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }

    function calculateColWidths($dataRows, $headers){
        $pageWidth = $this->GetPageWidth() - 2*$this->lMargin;
        $minWidths = [];

        foreach ($headers as $col) {
            $minWidths[] = $this->GetStringWidth(iconv('UTF-8','windows-1256',$col))+10;
        }

        foreach($dataRows as $row){
            foreach($row as $i => $cell){
                $w = $this->GetStringWidth(iconv('UTF-8','windows-1256',$cell))+10;
                if($w > $minWidths[$i]) $minWidths[$i] = $w;
            }
        }

        $total = array_sum($minWidths);
        if($total > $pageWidth){
            $scale = $pageWidth / $total;
            foreach($minWidths as $i => $w){
                $minWidths[$i] = $w * $scale;
            }
        }

        $this->colWidths = $minWidths;
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

$query = "
    SELECT 
        i.invoice_number,
        c.name AS customer_name,
        ii.service_name,
        ii.service_price AS amount,
        i.due_date,
        i.status
    FROM invoices i
    JOIN customers c ON i.customer_id = c.id
    JOIN invoice_items ii ON ii.invoice_id = i.id
    WHERE 1
";

if ($search) $query .= " AND c.name LIKE '%".$conn->real_escape_string($search)."%'";
if ($filter_status) $query .= " AND i.status='".$conn->real_escape_string($filter_status)."'";
if ($filter_month) $query .= " AND DATE_FORMAT(i.created_at,'%Y-%m')='".$conn->real_escape_string($filter_month)."'";

$query .= " ORDER BY i.created_at DESC";
$result = $conn->query($query);

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = [
        $row['invoice_number'],
        $row['customer_name'],
        $row['service_name'],
        number_format($row['amount'],2),
        date('Y-m-d', strtotime($row['due_date'])),
        $row['status']
    ];
}

$headers = ['Invoice #','Customer','Service','Amount','Due Date','Status'];
$pdf->calculateColWidths($rows,$headers);
$pdf->HeaderRow($headers);

foreach($rows as $row){
    foreach($row as $i => $cell){
        $pdf->Cell($pdf->colWidths[$i],8,iconv('UTF-8','windows-1256',$cell),1,0,'C');
    }
    $pdf->Ln();
}

ob_end_clean();
$pdf->Output('D','invoices.pdf');
exit;
?>
