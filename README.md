# Affinity

Affinity est une application Symfony 6.4 de rencontres. Elle permet de compléter un profil,
de découvrir d'autres profils, d'envoyer des cœurs, de gérer les matchs et les blocages.

## Lancer le projet

1. Installer les dépendances : `composer install`
2. Configurer `DATABASE_URL` dans `.env.local`
3. Créer la base et appliquer les migrations :
   `php bin/console doctrine:database:create`
   `php bin/console doctrine:migrations:migrate`
4. Charger les profils de démonstration :
   `php bin/console app:charger-profils`
5. Démarrer Symfony :
   `symfony server:start`
   ou `php -S 127.0.0.1:8000 -t public`
6. Connectez-vous avec les identifiants Email:pixel35@example.fr, password: 'Affinty2026!' ou lune29@example. Le mot de passe reste le meme pour tous les comptes
## Routes

Sortie principale de `php bin/console debug:router` :

| Nom | Méthodes | Chemin |
|---|---|---|
| `_preview_error` | ANY | `/_error/{code}.{_format}` |
| `coeur_envoyer` | POST | `/profils/{id}/coeur` |
| `coeur_retirer` | POST | `/profils/coeurs/{id}/retirer` |
| `coeur_mes_coeurs` | GET | `/mes_Coeurs` |
| `tuteur_nouveau` | GET | `/tuteur/nouveau` |
| `tuteur_enregistrer` | POST | `/tuteur/enregistrer` |
| `home` | GET | `/` |
| `explorer` | GET | `/explorer` |
| `profil_choisir` | GET/POST | `/choisir-profil` |
| `mon_profil` | GET | `/view_profil` |
| `profil` | GET | `/profils/{id}` |
| `profil_bloquer` | POST | `/profils/{id}/bloquer` |
| `profil_nouveau` | GET/POST | `/nouveau` |
| `profil_modifier` | GET/POST | `/profils/{id}/modifier` |
| `app_register` | ANY | `/register` |
| `app_verify_email` | ANY | `/verify/email` |
| `app_login` | ANY | `/login` |
| `app_logout` | ANY | `/logout` |
| `stats_index` | GET | `/statistiques` |
| `calcul` | GET | `/calcul/{n}` |

## Choix techniques

- L'authentification est générée/utilisée via Symfony Security et les formulaires MakeBundle.
- À la création d'un compte, un profil vide est associé automatiquement à l'utilisateur.
  Il doit ensuite être complété. Un utilisateur ne peut avoir qu'un seul profil, afin
  de garantir l'authenticité d'une personne ; cette règle diffère du TP6.
- Les profils de moins de 18 ans ne peuvent pas être complétés : la date de naissance
  est contrôlée côté serveur.
- `app:charger-profils` remplit la base avec 16 utilisateurs et profils de démonstration.
- Pour le frontend, Le template Hustle Bee a été téléchargé puis personnalisé .
- Les actions sensibles utilisent des jetons CSRF. Les erreurs de formulaire sont
  affichées sous les champs concernés.
- Découvrir exclut le profil courant, les personnes déjà likées et les deux sens des blocages.
- Le blocage empêche l'affichage dans Découvrir et l'envoi de cœur dans le sens bloqué.

## Limites 

- `MAILER_DSN=null://null` : l'envoi réel de l'e-mail de vérification n'est pas configuré.

- Le test complet des interactions à deux comptes nécessite deux sessions authentifiées.
- Le blocage empêche l'affichage dans Découvrir mais la fonctionnalité de déblocage d'un profil n'a pas été implémentée
- Certaines vues comme formulaire.html.twig doivent etre améliorées coté design

## perspectives

- Désactiver un profil
- Débloquer un profil
- Attribuer des roles aux utilisateurs (ex: admin)