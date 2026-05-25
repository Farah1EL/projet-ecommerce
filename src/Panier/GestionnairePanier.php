<?php

namespace App\Panier;

use App\Entity\Panier;

class GestionnairePanier
{
    public function traiterPanier(Panier $panier, InterfacePanier $strategie): Panier
    {
        return $strategie->recupererPanier('panier');
    }
}
