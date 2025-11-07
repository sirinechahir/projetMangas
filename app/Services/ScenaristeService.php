<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Scenariste;
use Illuminate\Database\QueryException;

class ScenaristeService
{
    public function getListScenariste(){
        try{
            $liste=Scenariste::all();
            return $liste;
        }catch (QueryException $exception){
            $userMessage="Impossble d'accéder à la base de données.";
            throw new UserException($userMessage,$exception->getMessage(), $exception->getCode());
        }
    }

}
