<?php
namespace App\Http\Controllers ;
use App\Services\CalculatriceService ;

class CalculatriceController_2 extends Controller
{
    public function index()
    {
            $variable = new CalculatriceService() ;
            $result = $variable->aditioner(3,12) ;
            return view( 'calculatrice' , compact($result) );
    }

}


?>