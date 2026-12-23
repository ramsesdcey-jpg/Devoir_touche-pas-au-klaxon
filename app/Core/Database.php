<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    /**
     * Crée une connexion PDO à la base MySQL.
     *
     * Utilise une base séparée en environnement de test.
     *
     * @return PDO Connexion active à la base.
     */
    public static function connect(): PDO
    {
        $isTest = getenv('APP_ENV') === 'test';

        $configFile = $isTest
            ? '/config/database.test.php'
            : '/config/database.php';

        $configPath = dirname(__DIR__, 2) . $configFile;

        if (!is_file($configPath)) {
            throw new RuntimeException(
                'Fichier de configuration MySQL introuvable.'
            );
        }

        $config = require $configPath;

        // Protection : ne jamais exécuter des tests
        // sur une autre base de données.
        if (
            $isTest
            && $config['dbname'] !== 'covoiturage_test'
        ) {
            throw new RuntimeException(
                'Sécurité : base de test incorrecte.'
            );
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            $config['dbname']
        );

        try {
            $pdo = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE =>
                        PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE =>
                        PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            if ($isTest) {
                $actualDatabase = $pdo->query(
                    'SELECT DATABASE()'
                )->fetchColumn();

                if ($actualDatabase !== 'covoiturage_test') {
                    throw new RuntimeException(
                        'Sécurité : connexion hors base de test.'
                    );
                }
            }

            return $pdo;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            throw new RuntimeException(
                'Impossible de se connecter à la base.',
                0,
                $exception
            );
        }
    }
}