<?php
/*************************************************************************
 *	Description from script: This script send by PHP-Curl a 
 *	request to Webservice config.
 *	Return: Json Object string
 *	Autor: andreavila
 *	Autor Url: airsistemasweb.com.br
 *	Version: 1.1
 *	Dependencys: index.php, config.php.
 *	Last Atualization: 01/01/2015
 *	Autor Last Atualization: me
 *	Customer: Learn Test
 *	Note: If you copy this to use ? Please remember me ! Thanks so mush.
*************************************************************************/

//show errors:
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('config.php');

class DataPush extends NewConnect {

	public $id;
	public $cidades;
	public $json_array = array();
	public $json_data = array();
	public $error = null;
	public $msgerror = null;

	public function __construct($id = null) {

		$this->cidades = ("14,15,16,17,18,19,20");
		if( isset($id) && empty($id) ){
			$this->error = 1;
			$this->msgerror = "Id state not exist";
		} else {
			$this->id = $id;
			$this->error = 0;
		}
	}


	public function querySelect(){

		$query = "SELECT * FROM cidades WHERE estados_cod_estados = $this->id and cod_cidades in (" . $this->cidades . ");";
		$qry_result = NewConnect::selectQuery($query);

		if( $qry_result === true){
			$qry_assoc = NewConnect::selectFetchAssoc(true);
			return $qry_assoc;
		} else {
			$error = 1;
			$msgerror = "Id state not data result in database";
			return $qry_result;
		}
	}
			

	public function convertArrayToJson($json_array){

		if(isset($json_array)){
			$json_data = json_encode($json_array , JSON_FORCE_OBJECT);
			return $json_data;
		} else {
			$error = 2;
			$msgerror = "Not data result to convert in database";
			return false;
		}
	}
}
?>