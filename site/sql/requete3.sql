SELECT
  d.numDessin,
  co.annee,
  co.theme AS descriptionConcours,
  uc.nom  AS nomCompetiteur,
  uc.prenom AS prenomCompetiteur,
  d.commentaire AS commentaireDessin,
  e.note,
  e.commentaire AS commentaireEvaluation,
  ue.nom AS nomEvaluateur,
  ue.prenom AS prenomEvaluateur
FROM Dessin d, Concours co, Evaluation e,
     Competiteur comp, Utilisateur uc,
     Evaluateur ev, Utilisateur ue
WHERE d.numConcours = co.numConcours
  AND e.numDessin = d.numDessin
  AND d.numCompetiteur = comp.numCompetiteur
  AND comp.numCompetiteur = uc.numUtilisateur
  AND e.numEvaluateurs = ev.numEvaluateur
  AND ev.numEvaluateur = ue.numUtilisateur
ORDER BY co.annee, co.saison, d.numConcours, d.numDessin;
