<?php

namespace App\Command;

use App\Entity\Product;
use App\Entity\Category;
use App\Entity\Brand;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use App\Repository\BrandRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsCommand(
    name: 'app:import-products',
    description: 'Importe les produits depuis un fichier XML'
)]
class ImportProductsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ProductRepository $productRepository,
        private CategoryRepository $categoryRepository,
        private BrandRepository $brandRepository,
        private SluggerInterface $slugger
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Import des produits depuis XML');

        $now = new \DateTimeImmutable();
        $batchSize = 50; // Nombre de produits à traiter avant flush + clear
        $i = 0;

        // --- Charger le XML ---
        $xmlFile = __DIR__ . '/../../var/import/products/products.xml'; // adapte le chemin
        if (!file_exists($xmlFile)) {
            $io->error("Le fichier XML n'existe pas : $xmlFile");
            return Command::FAILURE;
        }

        $xml = simplexml_load_file($xmlFile);
        if (!$xml) {
            $io->error("Impossible de lire le fichier XML");
            return Command::FAILURE;
        }

        $io->note(count($xml->product) . " produits trouvés dans le XML");

        foreach ($xml->product as $xmlProduct) {
            // --- Category ---
            $categoryName = (string) $xmlProduct->category;
            $category = $this->categoryRepository->findOneBy(['name' => $categoryName]);
            if (!$category) {
                $category = new Category();
                $category->setName($categoryName);
                $category->setSlug(strtolower($this->slugger->slug($categoryName)));
                $category->setIsActive(true);
                $category->setUpdatedAt($now);
                $this->entityManager->persist($category);
            }

            // --- Brand ---
            $brandName = (string) $xmlProduct->brand;
            $brand = $this->brandRepository->findOneBy(['name' => $brandName]);
            if (!$brand) {
                $brand = new Brand();
                $brand->setName($brandName);
                $brand->setSlug(strtolower($this->slugger->slug($brandName)));
                $brand->setIsActive(true);
                $this->entityManager->persist($brand);
            }

            // --- Product ---
            $supplierRef = (string) $xmlProduct->reference;
            $product = $this->productRepository->findOneBy(['supplierReference' => $supplierRef]) ?? new Product();

            $product->setSupplierName((string) $xmlProduct->supplierName);
            $product->setSupplierReference($supplierRef);
            $product->setDisplayName((string) $xmlProduct->name);
            $product->setSlug(strtolower($this->slugger->slug((string) $xmlProduct->name)));
            $product->setPrice((string) $xmlProduct->price);
            $product->setIsActive(true);
            $product->setCategory($category);
            $product->setBrand($brand);

            if (method_exists($product, 'setUpdatedAt')) {
                $product->setUpdatedAt($now);
            }

            $this->entityManager->persist($product);

            // --- Flush et clear par batch ---
            if (++$i % $batchSize === 0) {
                $this->entityManager->flush();
                $this->entityManager->clear();
                $io->progressAdvance($batchSize);
            }
        }

        // --- Flush final pour les derniers produits ---
        $this->entityManager->flush();
        $this->entityManager->clear();

        $io->success("Import terminé pour $i produits !");
        return Command::SUCCESS;
    }
}