SELECT
  cl.region,
  AVG(e.note) AS moyenneNotes
FROM Evaluation e, Dessin d, Competiteur comp, Utilisateur u, Club cl
WHERE e.numDessin = d.numDessin
  AND d.numCompetiteur = comp.numCompetiteur
  AND comp.numCompetiteur = u.numUtilisateur
  AND u.numClub = cl.numClub
GROUP BY cl.region
ORDER BY moyenneNotes DESC
LIMIT 1;
