SELECT
  co.numConcours,
  co.annee,
  co.saison,
  co.theme,
  COUNT(DISTINCT d.numDessin) AS nbDessins,
  AVG(e.note) AS moyenneNotes,
  MIN(e.note) AS noteMin,
  MAX(e.note) AS noteMax
FROM Concours co, Dessin d, Evaluation e
WHERE co.numConcours = d.numConcours
  AND d.numDessin = e.numDessin
GROUP BY co.numConcours, co.annee, co.saison, co.theme
ORDER BY co.annee,
         FIELD(co.saison,'Hiver','Printemps','Ete','Automne'),
         co.numConcours;
