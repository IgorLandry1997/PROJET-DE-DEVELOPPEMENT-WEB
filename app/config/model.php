<?php

namespace Config;

use Config\App;

class Model
{
	const DATABASE_TYPE = "MySql";  // "csv"
	const DATABASE_NAME = "press_2026_v11";

	const MENU_DB =  'menu.xml'; // menu description

	const LOGIN_API_URL = 'https://playground.burotix.be/login/';

	const BANNER_API_URL = 'http://playground.burotix.be/adv/banner_for_isfce.json';

	const LOGIN_DB = 'login.csv'; // user description

	/**
	 * Méthode pour obtenir les paramètres de la base de données en fonction de MACHINE
	 */
	public static function getDatabaseConfig(): array
	{
		switch (App::MACHINE) {
			case "classe38":
				return [
					'DATABASE_PORT' => 3307,
					'DATABASE_USERNAME' => 'root',
					'DATABASE_PASSWORD' => '',
				];
			case "home":
			default:
				return [
					'DATABASE_PORT' => 3306,
					'DATABASE_USERNAME' => 'root',
					'DATABASE_PASSWORD' => '',
				];
		}
	}

	/**
	 * Méthode pour obtenir le DSN (Data Source Name)
	 */
	public static function getDsn(): string
	{
		$dbConfig = self::getDatabaseConfig();
		return "mysql:host=localhost;dbname=" . Model::DATABASE_NAME . ";port=" . $dbConfig['DATABASE_PORT'] . ";";
	}

}





