<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:test-xml',
    description: 'Test la lecture de la base de produits XML'
)]
class TestXmlCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $xmlFile = __DIR__ . '/../../var/import/products/produits.xml';

        if (!file_exists($xmlFile)) {
            $io->error("Le fichier XML n'existe pas : $xmlFile");
            return Command::FAILURE;
        }

        $xml = simplexml_load_file($xmlFile);
        if (!$xml) {
            $io->error("Impossible de lire le fichier XML");
            return Command::FAILURE;
        }

        $io->success(count($xml->product) . " produits trouvés dans le XML");

        // Affiche les 5 premiers produits pour vérifier
        $io->section('Exemple de produits :');
        $i = 0;
        foreach ($xml->product as $p) {
            $io->text("- Nom : " . (string)$p->name . " | Réf : " . (string)$p->reference);
            if (++$i >= 5) break;
        }

        return Command::SUCCESS;
    }
}