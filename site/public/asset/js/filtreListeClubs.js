document.addEventListener("DOMContentLoaded", () => {
  const rows = document.querySelectorAll("#tableClubs tr");
  if (!rows.length) return;

  const form = document.getElementById("clubFiltersForm");

  const filters = {
    nom: document.getElementById("filterNom"),
    ville: document.getElementById("filterVille"),
    departement: document.getElementById("filterDepartement"),
    region: document.getElementById("filterRegion"),
    adherentsMin: document.getElementById("filterAdherentsMin"),
  };

  function filtrerTableau() {
    const valeurs = {
      nom: (filters.nom?.value || "").toLowerCase().trim(),
      ville: (filters.ville?.value || "").toLowerCase().trim(),
      departement: (filters.departement?.value || "").toLowerCase().trim(),
      region: (filters.region?.value || "").toLowerCase().trim(),
      adherentsMin: parseInt(filters.adherentsMin?.value || "", 10),
    };

    rows.forEach((row) => {
      const rowNom = (row.dataset.nom || "").toLowerCase();
      const rowVille = (row.dataset.ville || "").toLowerCase();
      const rowDepartement = (row.dataset.departement || "").toLowerCase();
      const rowRegion = (row.dataset.region || "").toLowerCase();
      const rowAdherents = parseInt(row.dataset.adherents || "0", 10);

      const match =
        rowNom.includes(valeurs.nom) &&
        rowVille.includes(valeurs.ville) &&
        rowDepartement.includes(valeurs.departement) &&
        rowRegion.includes(valeurs.region) &&
        (Number.isNaN(valeurs.adherentsMin) ||
          rowAdherents >= valeurs.adherentsMin);

      row.style.display = match ? "" : "none";
    });
  }

  Object.values(filters).forEach((input) => {
    if (input) input.addEventListener("input", filtrerTableau);
  });

  form?.addEventListener("submit", (e) => {
    e.preventDefault();
    filtrerTableau();
  });

  document.getElementById("resetFilters")?.addEventListener("click", (e) => {
    e.preventDefault();
    Object.values(filters).forEach((input) => {
      if (input) input.value = "";
    });
    filtrerTableau();
  });

  document.getElementById("backBtn")?.addEventListener("click", (e) => {
    e.preventDefault();
    history.length > 1
      ? history.back()
      : (window.location.href = "accueil.php");
  });
});
