<?php

require_once __DIR__ . '/BaseService.php';
require_once dirname(__DIR__) . '/Model/Domaine.php';

class DomaineService extends BaseService 
{
    // instead $domaine name it $model 
    private Domaine $domaine;

    public function __construct()
    {
        $this->domaine = new Domaine();
    }

    public function listerDomaines(): array
    {
        return $this->domaine->afficherTous();
    }

    public function ajouterDomaine(array $input): array
    {
        $nom = trim($input['nom'] ?? '');
        $description = trim($input['description'] ?? '');

        if (empty($nom) || empty($description)) {
            throw new InvalidArgumentException("Tous les champs sont obligatoires");
        }

        $this->validateNomLength($nom);

        if ($this->domaine->existeNom($nom)) {
            throw new InvalidArgumentException("Ce nom de domaine existe déjà");
        }

        $this->domaine->ajouter($nom, $description);

        return [
            'success' => true,
            'message' => 'Domaine ajouté avec succès'
        ];
    }
}
