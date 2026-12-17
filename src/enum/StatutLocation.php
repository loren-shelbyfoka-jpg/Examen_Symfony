<?php 
namespace App\enum;

enum StatutLocation: String {
    case EN_ATTENTE= 'en_attente';
    case CONFIRME= 'confirme';
    case RETOURNE= 'retourne';

    public function label(): String{
        return match($this){
            self::EN_ATTENTE => "En attente",
            self::CONFIRME =>"Confirme",
            self::RETOURNE =>"Retourne",

        };
    }
}