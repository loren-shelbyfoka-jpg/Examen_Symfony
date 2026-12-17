<?php
namespace App\Dto;
use App\Entity\Materiel;
use App\Enum\TypeMateriel;

final readonly class MaterielListDto{
    public function __construct(
         public int $id,
         public string $libelle,
         public TypeMateriel $type,
         public int $qte,
    ){
        
        
    }
     public static function FromEntity(Materiel $materiel):self{
            return new self(
                $materiel->getId(),
                $materiel->getLibelle(),
                $materiel->getQteTotal(),
                $materiel->getType(),
            );
     }
}