# MLD — Livraison à moto

Clé primaire en **gras**, `#` = clé étrangère.

- moto (**id_moto**, immatriculation, marque)
- livreur (**id_livreur**, nom, prenom)
- depot (**id_depot**, nom)
- zone (**id_zone**, nom)
- trajet (**id_trajet**, #id_depot, #id_zone, distance_km)
- tournee (**id_tournee**, date_heure_debut, date_heure_fin, recette, carburant, #id_moto, #id_livreur, #id_depot, #id_zone)
- panne (**id_panne**, date_debut, date_fin, #id_moto)
- versement_min (**id_versement_min**, montant, date_application, #id_moto)
- param_salaire (**id_param**, pct_haut, pct_bas, date_application)
