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

require('data.php');

/**
 * @params Not params to connect db from static class
 * 
 */
$start_connect_db = DataPush::NextConnect();
$status_selected_db = NewConnect::selectDb();
$request_method=$_SERVER["REQUEST_METHOD"];

	switch($request_method)
	{
		case 'GET':
			// Retrive Products
			if(!empty($_GET["id_estado"]))
			{
				$id_stats = intval($_GET["id_estado"]);
				$result_proccess = get_data($id_stats);
			} else {
				$result_proccess = get_data();
			}
			break;
		default:
			// Invalid Request Method
			header("HTTP/1.0 405 Method Not Allowed");
			break;
	}


	function get_data($id = null)
	{
		if ( (isset($id)) && (!empty($id)) )
		{
			$data = new DataPush($id);
			if( (isset($data)) && (!empty($data)) )
			{
				$response = $data->querySelect();
				if( (isset($response)) && (!empty($response)) ) {
					$response_json = $data->convertArrayToJson($response);
					return $response_json;
				}
			}
		} else {
			$id = null;
			return false;
		}
	}

	echo ($result_proccess);

?>