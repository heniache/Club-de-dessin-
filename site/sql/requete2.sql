SELECT
  d.numDessin,
  e.note,
  uc.nom AS nomCompetiteur,
  uc.prenom AS prenomCompetiteur,
  co.theme AS descriptionConcours,
  co.theme AS themeConcours
FROM Evaluation e, Dessin d, Competiteur comp, Utilisateur uc, Concours co
WHERE e.numDessin = d.numDessin
  AND d.numCompetiteur = comp.numCompetiteur
  AND comp.numCompetiteur = uc.numUtilisateur
  AND d.numConcours = co.numConcours
  AND YEAR(e.dateEvaluation) = 2024
ORDER BY e.note ASC, d.numDessin ASC;
