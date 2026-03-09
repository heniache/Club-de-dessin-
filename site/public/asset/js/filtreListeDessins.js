document.addEventListener("DOMContentLoaded", () => {
  // Get all filterable items (table rows, list items, tree sections)
  const tableRows = document.querySelectorAll("#tableDessins tr");
  const listItems = document.querySelectorAll("#listeDessins > li");
  const treeSections = document.querySelectorAll(
    "#arborescenceDessins > .tree-concours",
  );

  const filters = {
    competiteur: document.getElementById("filterCompetiteur"),
    evaluateur: document.getElementById("filterEvaluateur"),
    club: document.getElementById("filterClub"),
    concours: document.getElementById("filterConcours"),
  };

  const resetBtn = document.getElementById("resetFilters");

  function filtrerDessins() {
    const valeurs = {
      competiteur: (filters.competiteur?.value || "").toLowerCase().trim(),
      evaluateur: (filters.evaluateur?.value || "").toLowerCase().trim(),
      club: (filters.club?.value || "").toLowerCase().trim(),
      concours: (filters.concours?.value || "").toLowerCase().trim(),
    };

    // Filter table rows
    tableRows.forEach((row) => {
      const rowCompetiteur = (row.dataset.competiteur || "").toLowerCase();
      const rowEvaluateur = (row.dataset.evaluateur || "").toLowerCase();
      const rowClub = (row.dataset.club || "").toLowerCase();
      const rowConcours = (row.dataset.concours || "").toLowerCase();

      const match =
        rowCompetiteur.includes(valeurs.competiteur) &&
        rowEvaluateur.includes(valeurs.evaluateur) &&
        rowClub.includes(valeurs.club) &&
        rowConcours.includes(valeurs.concours);

      row.style.display = match ? "" : "none";
    });

    // Filter list items
    listItems.forEach((item) => {
      const itemCompetiteur = (item.dataset.competiteur || "").toLowerCase();
      const itemEvaluateur = (item.dataset.evaluateur || "").toLowerCase();
      const itemClub = (item.dataset.club || "").toLowerCase();
      const itemConcours = (item.dataset.concours || "").toLowerCase();

      const match =
        itemCompetiteur.includes(valeurs.competiteur) &&
        itemEvaluateur.includes(valeurs.evaluateur) &&
        itemClub.includes(valeurs.club) &&
        itemConcours.includes(valeurs.concours);

      item.style.display = match ? "" : "none";
    });

    // Filter tree sections
    treeSections.forEach((section) => {
      const sectionConcours = (section.dataset.concours || "").toLowerCase();
      const competiteurs = section.querySelectorAll(".tree-competiteur");
      const evaluateurs = section.querySelectorAll(".tree-evaluateur");
      let anyVisible = false;

      competiteurs.forEach((comp) => {
        const compName = (comp.dataset.competiteur || "").toLowerCase();
        const compClub = (comp.dataset.club || "").toLowerCase();

        const matchComp =
          compName.includes(valeurs.competiteur) &&
          compClub.includes(valeurs.club) &&
          sectionConcours.includes(valeurs.concours);

        comp.style.display = matchComp ? "" : "none";
        if (matchComp) anyVisible = true;
      });

      evaluateurs.forEach((comp) => {
        const compName = (comp.dataset.evaluateur || "").toLowerCase();
        const compClub = (comp.dataset.club || "").toLowerCase();

        const matchComp =
          compName.includes(valeurs.evaluateur) &&
          compClub.includes(valeurs.club) &&
          sectionConcours.includes(valeurs.concours);

        comp.style.display = matchComp ? "" : "none";
        if (matchComp) anyVisible = true;
      });

      // Hide concours section if no competiteur matches
      section.style.display =
        anyVisible ||
        (!valeurs.competiteur &&
          !valeurs.club &&
          sectionConcours.includes(valeurs.concours))
          ? ""
          : "none";

      // Hide concours section if no competiteur matches
      section.style.display =
        anyVisible ||
        (!valeurs.evaluateur &&
          !valeurs.club &&
          sectionConcours.includes(valeurs.concours))
          ? ""
          : "none";
    });
  }

  // Add event listeners for real-time filtering
  Object.values(filters).forEach((input) => {
    if (input) {
      input.addEventListener("input", filtrerDessins);
    }
  });

  // Reset button
  resetBtn?.addEventListener("click", (e) => {
    e.preventDefault();
    Object.values(filters).forEach((input) => {
      if (input) input.value = "";
    });
    filtrerDessins();
  });
});
