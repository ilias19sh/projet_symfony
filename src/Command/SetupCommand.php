<?php

namespace App\Command;

use PDO;
use PDOException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:setup')]
class SetupCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln("Starting project setup...");

        $host = $_ENV['DB_HOST'];
        $user = $_ENV['DB_USER'];
        $pass = $_ENV['DB_PASS'];
        $dbName = $_ENV['DB_NAME'];

        try {
            $pdo = new PDO("mysql:host=$host", $user, $pass);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            $output->writeln(" Database created (or already existed).");

        } catch (PDOException $e) {
            $output->writeln("<error>Impossible de créer la BDD: {$e->getMessage()}</error>");
            return Command::FAILURE;
        }

        $output->writeln(" Running migrations...");
        exec('php bin/console doctrine:migrations:migrate --no-interaction');

        $output->writeln(" Setup finished!");
        return Command::SUCCESS;
    }
}
