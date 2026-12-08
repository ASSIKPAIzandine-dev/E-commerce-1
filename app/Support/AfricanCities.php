<?php

namespace App\Support;

final class AfricanCities
{
    /**
     * Villes de livraison disponibles, regroupées par pays.
     *
     * @return array<string, list<string>>
     */
    public static function grouped(): array
    {
        return [
            'Togo' => ['Lomé', 'Kara', 'Sokodé', 'Atakpamé'],
            'Bénin' => ['Porto-Novo', 'Cotonou', 'Parakou', 'Abomey-Calavi'],
            'Côte d’Ivoire' => ['Yamoussoukro', 'Abidjan', 'Bouaké', 'San-Pédro'],
            'Burkina Faso' => ['Ouagadougou', 'Bobo-Dioulasso', 'Koudougou'],
            'Ghana' => ['Accra', 'Kumasi', 'Tamale', 'Takoradi'],
            'Nigeria' => ['Lagos', 'Abuja', 'Kano', 'Ibadan'],
            'Sénégal' => ['Dakar', 'Thiès', 'Saint-Louis', 'Ziguinchor'],
            'Mali' => ['Bamako', 'Sikasso', 'Ségou', 'Mopti'],
            'Niger' => ['Niamey', 'Zinder', 'Maradi', 'Agadez'],
            'Guinée' => ['Conakry', 'Kankan', 'Labé', 'Nzérékoré'],
            'Cameroun' => ['Yaoundé', 'Douala', 'Garoua', 'Bamenda'],
            'Gabon' => ['Libreville', 'Port-Gentil', 'Franceville'],
            'Congo' => ['Brazzaville', 'Pointe-Noire', 'Dolisie'],
            'RD Congo' => ['Kinshasa', 'Lubumbashi', 'Goma', 'Bukavu'],
            'Rwanda' => ['Kigali', 'Huye', 'Musanze', 'Rubavu'],
            'Kenya' => ['Nairobi', 'Mombasa', 'Kisumu', 'Nakuru'],
            'Tanzanie' => ['Dar es Salaam', 'Dodoma', 'Arusha'],
            'Maroc' => ['Casablanca', 'Rabat', 'Marrakech', 'Fès'],
            'Tunisie' => ['Tunis', 'Sfax', 'Sousse'],
            'Algérie' => ['Alger', 'Oran', 'Constantine', 'Annaba'],
            'Égypte' => ['Le Caire', 'Alexandrie', 'Louxor'],
            'Afrique du Sud' => ['Johannesburg', 'Le Cap', 'Durban', 'Pretoria'],
            'Madagascar' => ['Antananarivo', 'Toamasina', 'Antsirabe'],
            'Maurice' => ['Port-Louis', 'Curepipe', 'Vacoas'],
        ];
    }

    /**
     * @return list<string>
     */
    public static function countries(): array
    {
        return array_keys(self::grouped());
    }

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return array_values(array_merge(...array_values(self::grouped())));
    }
}
