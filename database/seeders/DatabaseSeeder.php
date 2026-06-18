<?php

namespace Database\Seeders;

use App\Models\Candidature;
use App\Models\OffreEmploi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $offres = [
            [
                'titre'            => 'Ingénieur·e Qualité Logiciel',
                'entreprise'       => 'Alstom',
                'ville'            => 'Saguenay',
                'salaire'          => null,
                'type_emploi'      => 'Temps plein',
                'description'      => 'Poste en assurance qualité logicielle au sein d\'une équipe technique dynamique chez Alstom à Saguenay.',
                'responsabilites'  => 'Développer et exécuter des plans de test, identifier les bogues et produire des rapports de qualité.',
                'exigences'        => 'Diplôme en informatique ou génie, expérience en AQ logicielle et connaissance des processus agiles.',
                'date_publication' => '2026-06-01',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Développeur·euse logiciel / fullstack – Équipe OMD',
                'entreprise'       => 'Confidentiel',
                'ville'            => 'Saguenay',
                'salaire'          => '60 000 $ – 115 000 $/an',
                'type_emploi'      => 'Temps plein',
                'description'      => 'Poste hybride (2 jours/semaine en présentiel) axé sur le développement et la maintenance d\'applications modernes.',
                'responsabilites'  => 'Développer et maintenir des applications web fullstack en collaborant avec les équipes produit et infrastructure.',
                'exigences'        => 'Maîtrise de PHP/Laravel, Vue.js ou React et 3 ans d\'expérience minimum en développement fullstack.',
                'date_publication' => '2026-05-28',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Ingénieur·e logiciel – Systèmes au sol / Opérations',
                'entreprise'       => 'Espace MDA',
                'ville'            => 'Saguenay',
                'salaire'          => null,
                'type_emploi'      => 'Temps plein',
                'description'      => 'MDA Space, pionnière de l\'exploration spatiale, recherche un·e ingénieur·e logiciel pour ses systèmes au sol.',
                'responsabilites'  => 'Concevoir et maintenir des logiciels de systèmes au sol et participer aux tests d\'intégration système.',
                'exigences'        => 'Baccalauréat en génie logiciel ou informatique et capacité d\'obtenir une cote de sécurité.',
                'date_publication' => '2026-06-03',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Développeur·euse / Consultant·e en intégration ServiceNow',
                'entreprise'       => 'NavitasPartners',
                'ville'            => 'Jonquière',
                'salaire'          => null,
                'type_emploi'      => 'Contrat',
                'description'      => 'Participation à des projets d\'intégration ServiceNow complexes pour des clients gouvernementaux et privés de la région.',
                'responsabilites'  => 'Concevoir et implémenter des intégrations ServiceNow, rédiger la documentation et supporter les déploiements clients.',
                'exigences'        => 'Maîtrise de ServiceNow, API REST, JSON/XML et expérience avec JavaScript côté serveur.',
                'date_publication' => '2026-05-20',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Analyste TI et ERP',
                'entreprise'       => 'Pyrotek',
                'ville'            => 'Saguenay',
                'salaire'          => '75 000 $/an',
                'type_emploi'      => 'Temps plein',
                'description'      => 'Rejoignez l\'équipe TI de Pyrotek, chef de file dans les secteurs de l\'aluminium et de l\'acier.',
                'responsabilites'  => 'Soutenir et optimiser les systèmes ERP, analyser les besoins des utilisateurs et assurer leur formation.',
                'exigences'        => 'DEC ou BAC en informatique de gestion et expérience avec un ERP tel que SAP, Oracle ou Dynamics.',
                'date_publication' => '2026-06-05',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Analyste métier des systèmes d\'information',
                'entreprise'       => 'STI Maintenance Technologie',
                'ville'            => 'Jonquière',
                'salaire'          => '31 $ – 49 $/h',
                'type_emploi'      => 'Temps plein',
                'description'      => 'Poste permanent à 37,5 h/semaine en langue française dans une entreprise de maintenance technologique.',
                'responsabilites'  => 'Analyser les besoins d\'affaires, rédiger les spécifications fonctionnelles et faciliter la communication entre les parties prenantes.',
                'exigences'        => 'Licence en informatique ou administration avec 1 à 2 ans d\'expérience et excellentes aptitudes en communication.',
                'date_publication' => '2026-05-15',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Réparateur·trice de matériel électronique',
                'entreprise'       => 'Service Électronique Professionnel (S.E.P.) Inc',
                'ville'            => 'Saguenay',
                'salaire'          => '35 $/h',
                'type_emploi'      => 'Temps plein',
                'description'      => 'Emploi permanent en conception, fabrication et réparation de matériel électronique industriel.',
                'responsabilites'  => 'Diagnostiquer, dépanner et réparer des équipements électroniques selon les normes du fabricant.',
                'exigences'        => 'DEC en électronique ou expérience équivalente et capacité à lire des schémas électroniques.',
                'date_publication' => '2026-06-08',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Livreur·euse',
                'entreprise'       => 'Restaurant Normandin',
                'ville'            => 'Roberval',
                'salaire'          => 'À partir de 13,30 $/h',
                'type_emploi'      => 'Temps partiel',
                'description'      => 'Poste à temps partiel avec horaires flexibles et avantages tarifaires sur les repas chez Normandin.',
                'responsabilites'  => 'Effectuer les livraisons aux clients et assurer leur satisfaction tout en maintenant le véhicule en bon état.',
                'exigences'        => 'Permis de conduire valide (classe 5) et bonne connaissance de la région de Roberval.',
                'date_publication' => '2026-06-10',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Représentant·e bilingue – Service à la clientèle (Automobile)',
                'entreprise'       => 'EBlock Inc.',
                'ville'            => 'Saguenay',
                'salaire'          => '45 000 $ – 50 000 $/an',
                'type_emploi'      => 'Télétravail',
                'description'      => 'Poste en télétravail bilingue pour une plateforme de vente aux enchères automobiles en ligne.',
                'responsabilites'  => 'Répondre aux demandes clients par téléphone et courriel et résoudre les problèmes liés aux transactions.',
                'exigences'        => 'Bilinguisme français/anglais obligatoire et maîtrise des outils informatiques courants.',
                'date_publication' => '2026-05-25',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Répartiteur·trice (H/F)',
                'entreprise'       => 'Groupe Morneau',
                'ville'            => 'Alma',
                'salaire'          => '56 000 $ – 69 300 $/an',
                'type_emploi'      => 'Temps plein',
                'description'      => 'Poste de jour pour la coordination des opérations de transport dans la région du Lac-Saint-Jean.',
                'responsabilites'  => 'Coordonner les routes des chauffeurs, communiquer avec les clients et gérer les imprévus en temps réel.',
                'exigences'        => 'Maîtrise de Microsoft Excel et Outlook, bonne gestion du stress et expérience en logistique (atout).',
                'date_publication' => '2026-06-02',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Agent·e-conseil – Expérience membre et client',
                'entreprise'       => 'Desjardins',
                'ville'            => 'Roberval',
                'salaire'          => null,
                'type_emploi'      => 'Temps partiel',
                'description'      => 'Poste à temps partiel en présentiel pour offrir un service-conseil de qualité aux membres de la caisse Desjardins.',
                'responsabilites'  => 'Accueillir et conseiller les membres, identifier leurs besoins et proposer les produits Desjardins adaptés.',
                'exigences'        => 'Diplôme d\'études secondaires, excellentes aptitudes en communication et capacité à travailler en équipe.',
                'date_publication' => '2026-06-07',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Livreur·euse de colis',
                'entreprise'       => 'Sylla Global Business inc.',
                'ville'            => 'Roberval',
                'salaire'          => '25,10 $ – 27,00 $/h',
                'type_emploi'      => 'Temps plein',
                'description'      => 'Poste en présentiel avec possibilité d\'heures supplémentaires pour la livraison de colis sur les routes assignées.',
                'responsabilites'  => 'Livrer les colis selon les horaires assignés et confirmer les livraisons dans le système informatique.',
                'exigences'        => 'Permis de conduire valide, sens de l\'organisation et capacité à soulever des charges jusqu\'à 30 kg.',
                'date_publication' => '2026-06-04',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Préposé·e au comptoir',
                'entreprise'       => 'St-Hubert',
                'ville'            => 'Roberval',
                'salaire'          => '16,60 $ – 20,00 $/h',
                'type_emploi'      => 'Temps partiel',
                'description'      => 'Poste à temps partiel dans une ambiance de travail agréable au sein d\'une équipe soudée chez St-Hubert.',
                'responsabilites'  => 'Accueillir les clients, prendre les commandes et maintenir la propreté et l\'organisation du comptoir.',
                'exigences'        => 'Diplôme d\'études secondaires, attitude positive et disponibilité les soirs et fins de semaine.',
                'date_publication' => '2026-06-09',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Magasinier·ère',
                'entreprise'       => 'Ministère des Ressources naturelles et des Forêts',
                'ville'            => 'Dolbeau-Mistassini',
                'salaire'          => null,
                'type_emploi'      => 'Temps plein',
                'description'      => 'Poste hybride à temps plein pour la réception, l\'entreposage et la distribution de matériel gouvernemental.',
                'responsabilites'  => 'Réceptionner, entreposer et distribuer le matériel tout en assurant le suivi informatique des stocks.',
                'exigences'        => 'Diplôme d\'études secondaires et expérience en gestion de stocks (atout).',
                'date_publication' => '2026-05-30',
                'est_active'       => true,
            ],
            [
                'titre'            => 'Technicien·ne en télécommunication',
                'entreprise'       => 'Ds-Xpert',
                'ville'            => 'Alma',
                'salaire'          => null,
                'type_emploi'      => 'Temps plein',
                'description'      => 'Poste à temps plein sans expérience requise — formation complète offerte en entreprise chez Ds-Xpert.',
                'responsabilites'  => 'Installer et entretenir des équipements de télécommunication, diagnostiquer les pannes et rédiger les rapports.',
                'exigences'        => 'DEC en électronique ou télécommunication (atout), connaissance des réseaux et permis de conduire valide.',
                'date_publication' => '2026-06-06',
                'est_active'       => true,
            ],
        ];

        foreach ($offres as $data) {
            $offre = OffreEmploi::create($data);

            // Quelques candidatures de test pour certaines offres actives
            if ($offre->est_active && rand(0, 1)) {
                $candidatsTest = [
                    ['nom' => 'Tremblay', 'prenom' => 'Maëlle',   'email' => 'maelle.tremblay@example.com',   'telephone' => '418-555-0101'],
                    ['nom' => 'Gagnon',   'prenom' => 'Raphaël',  'email' => 'raphael.gagnon@example.com',    'telephone' => '418-555-0202'],
                    ['nom' => 'Bouchard', 'prenom' => 'Laurence', 'email' => 'laurence.bouchard@example.com', 'telephone' => null],
                ];

                $nombre = rand(1, count($candidatsTest));
                foreach (array_slice($candidatsTest, 0, $nombre) as $c) {
                    Candidature::create([
                        'offre_emploi_id' => $offre->id,
                        'nom'             => $c['nom'],
                        'prenom'          => $c['prenom'],
                        'email'           => $c['email'],
                        'telephone'       => $c['telephone'],
                        'message'         => 'Je suis très intéressé·e par ce poste et je crois que mon profil correspond bien à vos besoins.',
                        'cv_path'         => null,
                    ]);
                }
            }
        }
    }
}
