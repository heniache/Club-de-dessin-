SELECT DISTINCT
  u.nom,
  u.prenom,
  u.adresse,
  TIMESTAMPDIFF(YEAR, u.dateNaissance, CURDATE()) AS age,
  co.theme AS descriptionConcours,
  co.dateDebut,
  co.dateFin,
  cl.nomClub,
  cl.departement,
  cl.region
FROM Utilisateur u, Competiteur comp, ParticipationCompetiteur pc, Concours co, Club cl
WHERE u.numUtilisateur = comp.numCompetiteur
  AND u.numClub = cl.numClub
  AND pc.numCompetiteur = comp.numCompetiteur
  AND pc.numConcours = co.numConcours
  AND co.annee = 2024
ORDER BY u.nom, u.prenom, co.dateDebut;
