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

	class NewConnect {

		//set attributes from your database:
		protected static $server = 'localhost';
		protected static $user = 'root';
		protected static $passwd = '123456';
		protected static $db = 'cidades_estado';
		
		//attributes this connection:
		protected static $db_mysqli = null;
		protected static $status_check_connect_db = null;
		protected static $status_check_connect_name_name_db = null;
		protected static $last_result_db = null;

		//not construct allowed:
		public function __construct()
		{
	    	die('Init function is not allowed');
		}

		public static function NextConnect()
		{
			if( self::$db_mysqli = mysqli_connect(self::$server, self::$user, self::$passwd, self::$db) ){
				self::$status_check_connect_db = self::$db_mysqli->select_db(self::$db);
				return self::$status_check_connect_db;
			} else {
				return ("Error not connected: " . self::$db_mysqli->connect_error);
			}
		}

		public static function selectDb()
		{
			if ($result = self::$db_mysqli->query("SELECT DATABASE()")) {
			    $row = $result->fetch_row();
			    self::$status_check_connect_db = $row[0];
			    $result->close();
			}
			return self::$status_check_connect_db;
		}

		public static function selectQuery($query)
		{
			if ($result = self::$db_mysqli->query($query)) {

				if($result->num_rows > 0 ){
					self::$last_result_db = $result;
					return true;
				} else {
					return false;
				}
			}
		}

		public static function selectFetchAssoc($result)
		{
			if( (self::$last_result_db) && ($result == true) )
			{
				$c = 0;
				while ($registro = self::$last_result_db->fetch_assoc())
				{
				 	$json_array[$c] = $registro;
				 	$c++;
				}
				return $json_array;
			}
		}
	}
?>