<?php
// src/Controller/FormController.php
namespace App\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class FormController
{
    private const SECTEURS = ['banque', 'industrie', 'sante', 'numerique', 'administration'];
    private const civilites = ['M', 'Mme'];
    private const COMPETENCES = [
 'web' => 'Développement web', 'java' => 'Java', 'devops' => 'DevOps',
 'cyber' => 'Cybersécurité', 'data' => 'Data / IA',
];

    // vérification
 #[Route('/tuteur/nouveau', methods: ['GET'])]
 public function nouveau(): Response
 {
 $html = <<<HTML
 <!DOCTYPE html>
 <html lang="fr">
 <head><meta charset="UTF-8"><title>Nouveau tuteur</title></head>
 <body>
 <h1>Inscription d'un tuteur</h1>
 <form action="/tuteur/enregistrer" method="post">
 <label>Nom : <input type="text" name="nom" required></label><br>
 <label>Prénom : <input type="text" name="prenom" required></label><br>
 <label>Email : <input type="email" name="email" required></label><br>
 <label for="civ-m">Civilité :</label>
 <input type="radio" name="civilite" required value="M" id="civ-m">
 <label for="civ-m">M.</label> <input type="radio" name="civilite" value="Mme" id="civ-mme">
 <label for="civ-mme">Mme</label> <br>
 <label for="secteur">Secteur d'activité de l'entreprise</label>
 <select name="secteur">
 <option value="banque">Banque/Assurance</option>
 <option value="industrie">Industrie</option>
 <option value="sante">Santé</option>
 </select>
 <fieldset>
 <legend>Domaines de compétences</legend>
    <label><input type="checkbox" name="competences[]" value="web"> web</label>
    <label><input type="checkbox" name="competences[]" value="java"> Java</label>
    <label><input type="checkbox" name="competences[]" value="devops"> Devops</label>
 </fieldset>
 <label for="langues">Langues parlées</label> <br>
 <select name="langues[]" multiple size="5">
 <option value="fr">Français</option>
 <option value="en">Anglais</option>
 
 </select>
 <label>Nombre maximum de stagiaires encadrés : 
 <input type="number" required name="nb_stagiaires" min="1" max="10"></label><br>
 <label>Disponibilité : <input type="date" name="disponibilite"></label><br>
 <textarea name="commentaires" rows="4" cols="50" placeholder="Commentaires"></textarea><br>

 <button type="submit">Enregistrer</button>
 </form>
 </body>
 </html>
 HTML;
 return new Response($html);
 }

#[Route('/tuteur/enregistrer', methods: ['POST'])]
public function enregistrer(Request $request): Response
{
   
    $nom = trim($request->request->get('nom', ''));
    $prenom = trim($request->request->get('prenom', ''));
    $email = trim($request->request->get('email', ''));
    $civilite = $request->request->get('civilite', '');
    $nbStagiaires = (int)$request->request->get('nb_stagiaires');
    $competences = trim($request->request->all('competences', []));
    $competencesHtml = "";
    foreach ($competences as $competence) {
        $competencesHtml .= '<li>' . htmlspecialchars($competence) . '</li>';
    }
    $errors = [];
    if (empty($nom)) {
        $errors[] = "Le nom est requis.";
    }
    if (empty($prenom)) {
        $errors[] = "Le prénom est requis.";
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    if (!empty($errors)) {
        return new Response(
            '<html><body><ul>' . implode('</li><li>', $errors) . '</li></ul></body></html>'
        );
    }
    if(empty($competences)) {
        $errors[] = "Au moins une compétence doit être sélectionnée.";
    }
    if (!in_array($secteur, self::SECTEURS, true)) { 
        
        $errors[] = "Le secteur d'activité sélectionné n'est pas valide.";
     }
     if (!in_array($civilite, self::civilites, true)) {
        $errors[] = "La civilité sélectionnée n'est pas valide.";
    }
    if (!empty($errors)) {
    return new Response(
        '<html><body><ul>' . implode('</li><li>', $errors) . '</li></ul></body></html>'
    );
    if(nbStagiaires < 1 || nbStagiaires > 10) {
        $errors[] = "Le nombre de stagiaires doit être compris entre 1 et 10.";
    }
}
}
private function formulaire(array $valeurs = [], array $erreurs = []): string
{
 $cases = '';
 foreach (self::COMPETENCES as $code => $libelle) {
 $coche = in_array($code, $valeurs['competences'] ?? [], true) ? 'checked' : '';
 $cases .= "<label><input type=\"checkbox\" name=\"competences[]\"
 value=\"$code\" $coche> $libelle</label><br>";
 }
}
}