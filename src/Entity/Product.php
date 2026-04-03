<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $supplierName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $supplierCategoryName = null;

    #[ORM\Column(length: 255)]
    private ?string $supplierReference = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $supplierDescription = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $supplierUpdateAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $displayName = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $shortDescription = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $price = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $salePrice = null;

    #[ORM\Column]
    private ?int $stock = 0;

    #[ORM\Column]
    private bool $isActive = true;

    #[ORM\Column]
    private bool $isFeatured = false;

    #[ORM\Column]
    private bool $isNew = false;

    #[ORM\Column]
    private bool $isAdultOnly = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $metaTitle = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $metaDescription = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?Category $category = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?Brand $brand = null;

    /**
     * @var Collection<int, ProductImage>
     */
    #[ORM\OneToMany(mappedBy: 'product', targetEntity: ProductImage::class, orphanRemoval: true, cascade: ['persist'])]
    private Collection $images;

    /**
     * @var Collection<int, ProductVariant>
     */
    #[ORM\OneToMany(mappedBy: 'product', targetEntity: ProductVariant::class, orphanRemoval: true)]
    private Collection $variants;

    public function __construct()
    {
        $this->images = new ArrayCollection();
        $this->variants = new ArrayCollection();
        $this->supplierUpdateAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getSupplierName(): ?string { return $this->supplierName; }
    public function setSupplierName(string $supplierName): static { $this->supplierName = $supplierName; return $this; }

    public function getSupplierCategoryName(): ?string { return $this->supplierCategoryName; }
    public function setSupplierCategoryName(?string $supplierCategoryName): static { $this->supplierCategoryName = $supplierCategoryName; return $this; }

    public function getSupplierReference(): ?string { return $this->supplierReference; }
    public function setSupplierReference(string $supplierReference): static { $this->supplierReference = $supplierReference; return $this; }

    public function getSupplierDescription(): ?string { return $this->supplierDescription; }
    public function setSupplierDescription(?string $supplierDescription): static { $this->supplierDescription = $supplierDescription; return $this; }

    public function getSupplierUpdateAt(): ?\DateTimeImmutable { return $this->supplierUpdateAt; }
    public function setSupplierUpdateAt(?\DateTimeImmutable $supplierUpdateAt): static { $this->supplierUpdateAt = $supplierUpdateAt ?? new \DateTimeImmutable(); return $this; }

    public function getDisplayName(): ?string { return $this->displayName; }
    public function setDisplayName(?string $displayName): static { $this->displayName = $displayName; return $this; }

    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }

    public function getShortDescription(): ?string { return $this->shortDescription; }
    public function setShortDescription(?string $shortDescription): static { $this->shortDescription = $shortDescription; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getPrice(): ?string { return $this->price; }
    public function setPrice(string $price): static { $this->price = $price; return $this; }

    public function getSalePrice(): ?string { return $this->salePrice; }
    public function setSalePrice(?string $salePrice): static { $this->salePrice = $salePrice; return $this; }

    public function getStock(): ?int { return $this->stock; }
    public function setStock(int $stock): static { $this->stock = $stock; return $this; }

    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $isActive): static { $this->isActive = $isActive; return $this; }

    public function isFeatured(): bool { return $this->isFeatured; }
    public function setIsFeatured(bool $isFeatured): static { $this->isFeatured = $isFeatured; return $this; }

    public function isNew(): bool { return $this->isNew; }
    public function setIsNew(bool $isNew): static { $this->isNew = $isNew; return $this; }

    public function isAdultOnly(): bool { return $this->isAdultOnly; }
    public function setIsAdultOnly(bool $isAdultOnly): static { $this->isAdultOnly = $isAdultOnly; return $this; }

    public function getMetaTitle(): ?string { return $this->metaTitle; }
    public function setMetaTitle(?string $metaTitle): static { $this->metaTitle = $metaTitle; return $this; }

    public function getMetaDescription(): ?string { return $this->metaDescription; }
    public function setMetaDescription(?string $metaDescription): static { $this->metaDescription = $metaDescription; return $this; }

    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): static { $this->category = $category; return $this; }

    public function getBrand(): ?Brand { return $this->brand; }
    public function setBrand(?Brand $brand): static { $this->brand = $brand; return $this; }

    /**
     * @return Collection<int, ProductImage>
     */
    public function getImages(): Collection { return $this->images; }
    public function addImage(ProductImage $image): static { 
        if (!$this->images->contains($image)) { 
            $this->images->add($image); 
            $image->setProduct($this); 
        } 
        return $this; 
    }
    public function removeImage(ProductImage $image): static { 
        if ($this->images->removeElement($image)) { 
            if ($image->getProduct() === $this) { 
                $image->setProduct(null); 
            } 
        } 
        return $this; 
    }

    // Getter pratique pour Twig : première image
    public function getFirstImage(): ?ProductImage
    {
        return $this->images->first() ?: null;
    }

    /**
     * @return Collection<int, ProductVariant>
     */
    public function getVariants(): Collection { return $this->variants; }
    public function addVariant(ProductVariant $variant): static { 
        if (!$this->variants->contains($variant)) { 
            $this->variants->add($variant); 
            $variant->setProduct($this); 
        } 
        return $this; 
    }
    public function removeVariant(ProductVariant $variant): static { 
        if ($this->variants->removeElement($variant)) { 
            if ($variant->getProduct() === $this) { 
                $variant->setProduct(null); 
            } 
        } 
        return $this; 
    }
}