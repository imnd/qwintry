<html>
<head>
<style type="text/css">
@page {   
  margin: 5;
}

.date span {
  background-color: #000;
  color:#FFF;
}

.date, .operator-name {
  text-align: right;
  font-size: 14px;
  font-family: Courier, monospace;
}

.operator-name {
  margin-top: 0px;
}

.barcode-container {
  text-align: center;
  margin-top: 0px;
}

.barcode-text {
  text-align:center;
  font-family: Courier, monospace;
  font-size: 24px;
  margin-top:5px;
}

</style>
</head>
<body>

<?php 

$barcodes = []; 
$date = date('d M Y', time());

foreach($codes as $k => $code) {
  //$barcodes[] = '<div class="date">' . $date . '</div><div class="barcode-container"><img src="' . $GLOBALS['base_url'] .'/'. 
    //drupal_get_path('module', 'bdr_warehouse') . '/barcode2.php?text='. $code .'" /></div>';

  $barcodes[] = '<div align="center"><div class="date"><span>&nbsp;' . $date . '&nbsp;</span></div><barcode style="margin-top:10px" type="C128A" size="0.8" height="1.2" code="'. $code .'" />'
  . '<div class="barcode-text">'. $code .'</div></div>';
}

echo implode('<div style="page-break-after:always"></div>', $barcodes);
?>

</body>
</html>