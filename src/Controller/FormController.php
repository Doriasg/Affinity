<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FormController
{
    private const SECTEURS = ['banque', 'industrie', 'sante', 'numerique', 'administration'];
    private const CIVILITES = ['M', 'Mme'];
    private const COMPETENCES = [
        'web' => 'Développement web',
        'java' => 'Java',
        'devops' => 'DevOps',
        'cyber' => 'Cybersécurité',
        'data' => 'Data / IA',
    ];

    #[Route('/tuteur/nouveau', name: 'tuteur_nouveau', methods: ['GET'])]
    public function nouveau(): Response
    {
        return new Response($this->formulaire());
    }

    #[Route('/tuteur/enregistrer', name: 'tuteur_enregistrer', methods: ['POST'])]
    public function enregistrer(Request $request): Response
    {
        $valeurs = [
            'nom' => trim((string) $request->request->get('nom', '')),
            'prenom' => trim((string) $request->request->get('prenom', '')),
            'email' => trim((string) $request->request->get('email', '')),
            'civilite' => (string) $request->request->get('civilite', ''),
            'secteur' => (string) $request->request->get('secteur', ''),
            'competences' => array_values(array_filter(
                (array) $request->request->all('competences'),
                'is_string'
            )),
            'langues' => array_values(array_filter(
                (array) $request->request->all('langues'),
                'is_string'
            )),
            'nb_stagiaires' => (string) $request->request->get('nb_stagiaires', ''),
            'disponibilite' => (string) $request->request->get('disponibilite', ''),
            'commentaires' => (string) $request->request->get('commentaires', ''),
        ];
        $erreurs = [];

        if ($valeurs['nom'] === '') {
            $erreurs['nom'] = 'Le nom est requis.';
        }
        if ($valeurs['prenom'] === '') {
            $erreurs['prenom'] = 'Le prénom est requis.';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "L'adresse email n'est pas valide.";
        }
        if (!in_array($valeurs['civilite'], self::CIVILITES, true)) {
            $erreurs['civilite'] = 'La civilité sélectionnée n’est pas valide.';
        }
        if (!in_array($valeurs['secteur'], self::SECTEURS, true)) {
            $erreurs['secteur'] = "Le secteur d'activité sélectionné n’est pas valide.";
        }
        if ($valeurs['competences'] === []) {
            $erreurs['competences'] = 'Au moins une compétence doit être sélectionnée.';
        } elseif (array_diff($valeurs['competences'], array_keys(self::COMPETENCES))) {
            $erreurs['competences'] = 'Une compétence sélectionnée n’est pas valide.';
        }
        $nbStagiaires = filter_var($valeurs['nb_stagiaires'], FILTER_VALIDATE_INT);
        if ($nbStagiaires === false || $nbStagiaires < 1 || $nbStagiaires > 10) {
            $erreurs['nb_stagiaires'] = 'Le nombre doit être compris entre 1 et 10.';
        }

        if ($erreurs !== []) {
            return new Response($this->formulaire($valeurs, $erreurs), 422);
        }

        return new Response('<html lang="fr"><body><h1>Inscription enregistrée</h1><p>Le tuteur a été enregistré.</p></body></html>');
    }

    private function formulaire(array $valeurs = [], array $erreurs = []): string
    {
        $h = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
        $v = static fn (string $key): string => $h($valeurs[$key] ?? '');
        $error = static fn (string $key) => isset($erreurs[$key])
            ? '<p style="color:#b42318;margin:4px 0">' . $h($erreurs[$key]) . '</p>'
            : '';
        $checked = static fn (string $key, string $value): string =>
            in_array($value, (array) ($valeurs[$key] ?? []), true) ? ' checked' : '';

        $competences = '';
        foreach (self::COMPETENCES as $code => $libelle) {
            $competences .= '<label><input type="checkbox" name="competences[]" value="' . $h($code) . '"' .
                $checked('competences', $code) . '> ' . $h($libelle) . '</label><br>';
        }

        $secteurOptions = '';
        foreach (self::SECTEURS as $secteur) {
            $secteurOptions .= '<option value="' . $h($secteur) . '"' .
                (($valeurs['secteur'] ?? '') === $secteur ? ' selected' : '') . '>' .
                $h(ucfirst($secteur)) . '</option>';
        }

        $civiliteM = ($valeurs['civilite'] ?? '') === 'M' ? ' checked' : '';
        $civiliteMme = ($valeurs['civilite'] ?? '') === 'Mme' ? ' checked' : '';
        $langueFr = $checked('langues', 'fr');
        $langueEn = $checked('langues', 'en');

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Nouveau tuteur</title></head>
<body>
<h1>Inscription d'un tuteur</h1>
<form action="/tuteur/enregistrer" method="post">
  <label>Nom : <input type="text" name="nom" required value="{$v('nom')}"></label>{$error('nom')}<br>
  <label>Prénom : <input type="text" name="prenom" required value="{$v('prenom')}"></label>{$error('prenom')}<br>
  <label>Email : <input type="email" name="email" required value="{$v('email')}"></label>{$error('email')}<br>
  <label>Civilité :</label>
  <input type="radio" name="civilite" required value="M"{$civiliteM}> M.
  <input type="radio" name="civilite" value="Mme"{$civiliteMme}> Mme
  {$error('civilite')}<br>
  <label for="secteur">Secteur :</label>
  <select id="secteur" name="secteur" required>{$secteurOptions}</select>{$error('secteur')}<br>
  <fieldset><legend>Domaines de compétences</legend>{$competences}</fieldset>{$error('competences')}
  <label>Langues parlées :<br>
    <select name="langues[]" multiple size="5">
      <option value="fr"{$langueFr}>Français</option>
      <option value="en"{$langueEn}>Anglais</option>
    </select>
  </label><br>
  <label>Nombre maximum de stagiaires :
    <input type="number" required name="nb_stagiaires" min="1" max="10" value="{$v('nb_stagiaires')}">
  </label>{$error('nb_stagiaires')}<br>
  <label>Disponibilité : <input type="date" name="disponibilite" value="{$v('disponibilite')}"></label><br>
  <label>Commentaires :<br><textarea name="commentaires" rows="4">{$v('commentaires')}</textarea></label><br>
  <button type="submit">Enregistrer</button>
</form>
</body>
</html>
HTML;
    }
}
