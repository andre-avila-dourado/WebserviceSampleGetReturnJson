<?php
/*************************************************************************
 *	Description from script: This script send by PHP-Curl request to Webservice config.
 *	Return: Json Object string
 *	Autor: andreavila
 *	Autor Url: https://airsistemasweb.com.br
 *	Version: 1.1
 *	Dependencys: data.php, config.php, getcontents.php
 *	Last Atualization: 01/01/2015
 *	Autor Last Atualization: me
 *	Customer: Learn Test
 *	Note: If you copy this to use ? Please remember me ! Thanks so mush.
*************************************************************************/


/**
 * @params set $showErrors 'true' or 'false' type (boolean):
 * 
 */
 $showErrors = true;

if($showErrors === true )
{
	error_reporting(E_ALL);
	ini_set('display_errors', 1);
}

/**
 * @params @id and @curl_path:
 * 
 * set param $id=1 or $id=null
 */

$id = 1;


/**
 * @params @id and @curl_path:
 * set param $curl_path="http://localhost/webservices/webservice_json/getcontents.php";
 */

 $curl_path = "http://localhost/webservices/webservice_json/getcontents.php";

/**
 * @params $data=null and $curl_conf=null:
 * 
 */

$data = null;
$curl_conf = null;

//Call curl init
$curl_conf = curl_init();

$result = curlSend($curl_conf,$curl_path,$id);

validateReturn($result);

	function validateReturn($result)
	{
		if( !empty($result) )
		{
			echo $result;
		} else {
			echo 'Error in return';
		}
	}

	function CurlSend($curl_conf, $curl_path, $params = null)
	{
		curl_setopt($curl_conf, CURLOPT_HTTPHEADER, Array('Content-Type application/x-www-form-urlencoded; charset=utf-8'));
		curl_setopt($curl_conf, CURLOPT_URL, $curl_path . ( $params != null ? "?id_estado=$params" : $params));
		curl_setopt($curl_conf, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl_conf, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl_conf, CURLOPT_TIMEOUT, 3);
		if( ($data = curl_exec($curl_conf) ) === false)
		{
		    echo 'Curl error: ' . curl_error($curl_conf);
		} else {
			$data_json = utf8_encode($data);
			$data_array_obj = json_decode($data_json, JSON_PRETTY_PRINT);
			return $data;
		}
		curl_close($curl_conf);
	}

?>