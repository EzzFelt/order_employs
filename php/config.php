<?php

	function db_connect()
	{
		$host = "localhost";
		$db_name = "atividade";
		$username = "root";
		$password = "";
		
		try
		{
			$pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
			$pdo->exec("set names utf8");
		}
		catch( PDOException $e)
		{
			echo 'ERRO: ' . $e->getMessage();
		}
		
		return $pdo;
	}

?>