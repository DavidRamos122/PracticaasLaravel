<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionControler extends Controller
{
    public function sumar ($numUno, $numDos){

        $resultSuma = $numUno + $numDos;

        return "El resultado es.. ". $resultSuma;

    }

    public function resta ($numUno, $numDos){
        
        $resultResta = $numUno - $numDos;

        return "La reata es.. ". $resultResta;
    }
    
    public function divicion ($numUno, $numDos){
        
        $resultDivicion = $numUno / $numDos;
        return "La divicion de estos numeros es.. " . $resultDivicion;
    }

    public function multiplicacion ($numUno, $numDos){
        
        $resultMultiplicacion = $numUno * $numDos;
        return "La divicion de estos numeros es.. " . $resultMultiplicacion;
    }
    public function ciadratica ($numUno, $numDos,$numTres){
        
        $raiz = sqrt($numDos * $numDos - 4 * $numUno * $numTres);
        $result = (-$numDos + $raiz) / (2 * $numUno);
        return "la cuadratica es.. ". $result;
    }
    
    
}
