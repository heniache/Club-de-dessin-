SELECT
  ue.nom AS nomEvaluateur,
  ue.prenom AS prenomEvaluateur,
  d.numConcours,
  COUNT(*) AS nbEvaluations,
  AVG(e.note) AS moyenneDonnee
FROM Evaluation e, Dessin d, Evaluateur ev, Utilisateur ue
WHERE e.numDessin = d.numDessin
  AND e.numEvaluateurs = ev.numEvaluateur
  AND ev.numEvaluateur = ue.numUtilisateur
GROUP BY ue.nom, ue.prenom, d.numConcours
ORDER BY ue.nom, ue.prenom, d.numConcours;
