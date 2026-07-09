<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the SQL Server database if it does not exist';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $database = config('database.connections.sqlsrv.database');
        $host = config('database.connections.sqlsrv.host');
        $port = config('database.connections.sqlsrv.port');
        $username = config('database.connections.sqlsrv.username');
        $password = config('database.connections.sqlsrv.password');

        try {
            $pdo = new \PDO("sqlsrv:server=$host,$port;Database=master;TrustServerCertificate=true", $username, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->query("SELECT database_id FROM sys.databases WHERE Name = '$database'");
            if (!$stmt->fetch()) {
                $pdo->exec("CREATE DATABASE [$database]");
                $this->info("Database '$database' created successfully.");
            } else {
                $this->info("Database '$database' already exists.");
            }
        } catch (\PDOException $e) {
            $this->error("Error creating database: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
