<?php
class EnLetras 
{ 
  var $Void = ""; 
  var $SP = " "; 
  var $Dot = "."; 
  var $Zero = "0"; 
  var $Neg = "Menos"; 
  var $substituir_un_mil_por_mil = true;
  var $anadir_MN_al_final = true;
  var $tratar_decimales = true;

  function ValorEnLetras($x, $Moneda_singular, $Moneda_plural="" ,$Centesima_parte_singular="", $Centesima_parte_plural="")  
  { 
    $s=""; 
    $Ent=""; 
    $Frc=""; 
    $Signo=""; 

    // Para compatibilizar la clase con la versión antigua
    $Moneda_plural = ($Moneda_plural == "") ? $Moneda_singular : $Moneda_plural;
    
    if(floatval($x) < 0) 
      $Signo = $this->Neg . " "; 
    else 
      $Signo = ""; 
     
    $s = number_format($x, 2, '.', ''); 
       
    $Pto = strpos($s, $this->Dot); 
         
    if ($Pto === false) 
    { 
      $Ent = $s; 
      $Frc = $this->Void; 
    } 
    else 
    { 
      $Ent = substr($s, 0, $Pto); 
      $Frc = substr($s, $Pto+1); 
    } 

    if($Ent == $this->Zero || $Ent == $this->Void) 
       $s = "Cero "; 
    elseif(strlen($Ent) > 7) 
    { 
       $s = $this->SubValLetra(intval(substr($Ent, 0, strlen($Ent) - 6))) .  
             "Millones " . $this->SubValLetra(intval(substr($Ent,-6, 6))); 
    } 
    else 
    { 
      $s = $this->SubValLetra(intval($Ent)); 
    } 

    if(substr($s,-9, 9) == "Millones " || substr($s,-7, 7) == "Millón ") 
       $s = $s . "de "; 
       
    if($this->substituir_un_mil_por_mil){
      if(substr($s,0,6)=="Un Mil"){
        $s = substr($s,3);
      }
    }
  
    if(!$this->tratar_decimales){
      $s = $s . (intval(abs($x))==1 ? $Moneda_singular : $Moneda_plural); 
      if($Frc != "00")
      { 
         $s = $s . " " . $Frc. "/100"; 
      } 
    } else {  
      $s = $s . (intval(abs($x))==1 ? $Moneda_singular : $Moneda_plural); 
      if($Frc == "00")
      { 
         $s = $s . " con " . $Frc. "/100"; 
      } else if($Frc != "00"){
         $tmpV = new EnLetras();
         $tmpV->anadir_MN_al_final = false;
         $tmpV->tratar_decimales = false;
         $s .= " con " . $tmpV->ValorEnLetras($Frc, $Centesima_parte_singular,$Centesima_parte_plural,"","");
      }
    }  
    return ($Signo . $s); 
  } 

  // Función corregida para evitar duplicaciones
  function SubValLetra($numero) 
  { 
    // Convertir a string y quitar ceros a la izquierda
    $numero = ltrim((string)$numero, '0');
    
    if ($numero === '') {
        return "Cero";
    }
    
    $n = (int)$numero;
    
    // Números especiales
    if ($n <= 20) {
        return $this->Parte($n);
    }
    
    // Para números entre 21 y 99
    if ($n < 100) {
        $decenas = floor($n / 10) * 10;
        $unidades = $n % 10;
        
        if ($n < 30) {
            // Números del 21 al 29 (veinti...)
            return "Veinti" . strtolower($this->Parte($unidades));
        } else {
            // Resto de decenas
            $texto = $this->Parte($decenas);
            if ($unidades > 0) {
                $texto .= " y " . $this->Parte($unidades);
            }
            return $texto;
        }
    }
    
    // Para números entre 100 y 999
    if ($n < 1000) {
        $centenas = floor($n / 100);
        $resto = $n % 100;
        
        $texto = $centenas == 1 ? "Ciento" : $this->Parte($centenas * 100);
        
        if ($resto > 0) {
            $texto .= " " . $this->SubValLetra($resto);
        }
        
        return $texto;
    }
    
    // Para números entre 1000 y 999999
    if ($n < 1000000) {
        $miles = floor($n / 1000);
        $resto = $n % 1000;
        
        if ($miles == 1) {
            $texto = "Mil";
        } else {
            $texto = $this->SubValLetra($miles) . " Mil";
        }
        
        if ($resto > 0) {
            $texto .= " " . $this->SubValLetra($resto);
        }
        
        return $texto;
    }
    
    // Para números de un millón en adelante
    $millones = floor($n / 1000000);
    $resto = $n % 1000000;
    
    if ($millones == 1) {
        $texto = "Un Millón";
    } else {
        $texto = $this->SubValLetra($millones) . " Millones";
    }
    
    if ($resto > 0) {
        $texto .= " " . $this->SubValLetra($resto);
    }
    
    return $texto;
  }

  function ReplaceStringFrom(&$x, $OldWrd, $NewWrd, $Ptr)
  {
    $x = substr($x, 0, $Ptr) . $NewWrd . substr($x, strlen($OldWrd) + $Ptr); 
  } 

  function Parte($x)
  { 
    // Tabla de conversión para números base
    $unidades = [
        0 => "Cero",
        1 => "Un",
        2 => "Dos",
        3 => "Tres",
        4 => "Cuatro",
        5 => "Cinco",
        6 => "Seis",
        7 => "Siete",
        8 => "Ocho",
        9 => "Nueve",
        10 => "Diez",
        11 => "Once",
        12 => "Doce",
        13 => "Trece",
        14 => "Catorce",
        15 => "Quince",
        16 => "Dieciseis",
        17 => "Diecisiete",
        18 => "Dieciocho",
        19 => "Diecinueve",
        20 => "Veinte",
        30 => "Treinta",
        40 => "Cuarenta",
        50 => "Cincuenta", 
        60 => "Sesenta", 
        70 => "Setenta", 
        80 => "Ochenta", 
        90 => "Noventa",
        100 => "Cien", 
        200 => "Doscientos", 
        300 => "Trescientos", 
        400 => "Cuatrocientos", 
        500 => "Quinientos", 
        600 => "Seiscientos", 
        700 => "Setecientos", 
        800 => "Ochocientos", 
        900 => "Novecientos", 
        1000 => "Mil", 
        1000000 => "Millón"
    ];
    
    return isset($unidades[$x]) ? $unidades[$x] : "";
  }
}