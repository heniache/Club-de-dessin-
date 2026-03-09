SELECT
  u.nom,
  u.prenom,
  TIMESTAMPDIFF(YEAR, u.dateNaissance, CURDATE()) AS age
FROM Utilisateur u, Competiteur comp
WHERE u.numUtilisateur = comp.numCompetiteur
  AND NOT EXISTS (
    SELECT 1
    FROM Concours co
    WHERE NOT EXISTS (
      SELECT 1
      FROM ParticipationCompetiteur pc
      WHERE pc.numCompetiteur = comp.numCompetiteur
        AND pc.numConcours = co.numConcours
    )
  )
ORDER BY age ASC, u.nom, u.prenom;
