<?php 
namespace App\enum;

enum TypeMateriel: String {
    case MAISON= 'maison';
    case BUREAU= 'bureau';
    

    public function label(): String{
        return match($this){
            self::MAISON => "Maison",
            self::BUREAU =>"Bureau",
            

        };
    }
}