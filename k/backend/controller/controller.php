<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../service/service.php" ;

class controller
{
    private ?service $variable = NULL ;
    public function __construct(?service $variable_1 = NULL)
    {
        $this->variable = $variable_1 ;
    } 

    public function connexion_service()
    {
        if($this->variable === NULL)
        {
            $this->variable = new service() ;
        }
        return $this->variable ;
    }

    public function handel_request(string $path , string $method):void 
    {
        $path = rtrim($path,'/') ?: '/domaine';


     



        if($path !== '/domaine')
        {
            http_response_code(405);
            echo json_encode(["message" => "invalid api" , "status" => false]);
            return ;
        }

        try
        {
            if(strtoupper($methode) === 'GET')
            {
                $this->fetch_controller() ;
                return ;
            }
            if(strtoupper($method) === 'POST')
            {
                $this->receive_controller() ;
                return ;
            }
            http_response_code(405);
            echo json_encode(["meassage"=>"invalid request" , "status"=>false]);
        }
        catch(InvalidArgumentException $e)
        {
            echo json_encode([
                "message" => "invalid argument exception" ,
                "status" => false ,
                "details" => (string) $e
            ]);
        }
        catch(Throwable $e)
        {
            echo json_encode([
                "message" => "error happend with Throwable" ,
                "status" => false ,
                "details" => (string) $e
            ]);
        }
        catch(PDOException $e)
        {
            echo json_encode([
                "message" => "database problem happening" ,
                "status" => false ,
                "details" => (string) $e
            ]);
        }
    }

    public function fetch_controller() :void
    {
       echo json_encode( $this->connexion_service()->fetch_service() );
    }

    public function receive_controller() :void
    {
        echo json_encode ($this->connexion_service()->receive_service(json_decode(file_get_contents("php://input"),true) ?? [] )) ;
    }

}


?>