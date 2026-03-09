SELECT
  d.numConcours,
  co.theme,
  d.numDessin,
  uc.nom AS nomCompetiteur,
  uc.prenom AS prenomCompetiteur,
  (SELECT AVG(e1.note) FROM Evaluation e1 WHERE e1.numDessin = d.numDessin) AS moyenneNote
FROM Dessin d, Concours co, Competiteur comp, Utilisateur uc
WHERE d.numConcours = co.numConcours
  AND d.numCompetiteur = comp.numCompetiteur
  AND comp.numCompetiteur = uc.numUtilisateur
  AND co.etat = 'evalue'
  AND (
    SELECT COUNT(*)
    FROM Dessin d2
    WHERE d2.numConcours = d.numConcours
      AND (SELECT AVG(e2.note) FROM Evaluation e2 WHERE e2.numDessin = d2.numDessin)
          > (SELECT AVG(e3.note) FROM Evaluation e3 WHERE e3.numDessin = d.numDessin)
  ) < 3
ORDER BY d.numConcours, moyenneNote DESC, d.numDessin;
