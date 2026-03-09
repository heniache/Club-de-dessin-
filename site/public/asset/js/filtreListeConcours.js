document.addEventListener("DOMContentLoaded", () => {
  const inputTheme = document.getElementById("filterTheme");
  const selectEtat = document.getElementById("filterEtat");
  const selectDateMode = document.getElementById("filterDateMode");
  const dateStartInput = document.getElementById("filterDateStart");
  const dateEndInput = document.getElementById("filterDateEnd");
  const andLabel = document.getElementById("filterAnd");
  const inputGroupDateEnd = document.getElementById("inputGroupDateEnd");
  const rows = document.querySelectorAll("#tableConcours tr");
  const resetBtn = document.getElementById("resetFilters");

  function filtrerTableau() {
    const themeRecherche = inputTheme.value.toLowerCase().trim();
    const etatRecherche = selectEtat.value.toLowerCase().trim();
    const modeDate = selectDateMode.value;
    const filterStart = dateStartInput.value;
    const filterEnd = dateEndInput.value;

    rows.forEach((row) => {
      const theme = row.dataset.theme || "";
      const etat = row.dataset.etat || "";
      const rowStart = row.dataset.dateStart;
      const rowEnd = row.dataset.dateEnd;

      const matchTheme = theme.includes(themeRecherche);
      const matchEtat = !etatRecherche || etat === etatRecherche;

      let matchDate = true;

      if (filterStart) {
        if (modeDate === "") {
          matchDate = !(rowEnd < filterStart || rowStart > filterStart);
        }
        if (modeDate === "avant") {
          matchDate = rowStart <= filterStart;
        }
        if (modeDate === "apres") {
          matchDate = rowEnd >= filterStart;
        }
        if (modeDate === "entre" && filterEnd) {
          matchDate = !(rowEnd < filterStart || rowStart > filterEnd);
        }
      }

      row.style.display = matchTheme && matchEtat && matchDate ? "" : "none";
    });
  }

  selectDateMode.addEventListener("change", () => {
    if (selectDateMode.value === "entre") {
      andLabel.style.display = "inline";
      if (inputGroupDateEnd) inputGroupDateEnd.style.display = "";
      dateEndInput.min = dateStartInput.value || "";
    } else {
      andLabel.style.display = "none";
      if (inputGroupDateEnd) inputGroupDateEnd.style.display = "none";
      dateEndInput.value = "";
      dateEndInput.min = "";
    }
    filtrerTableau();
  });

  dateStartInput.addEventListener("change", () => {
    if (selectDateMode.value === "entre") {
      dateEndInput.min = dateStartInput.value || "";
      if (dateEndInput.value && dateEndInput.value < dateEndInput.min) {
        dateEndInput.value = "";
      }
    }
    filtrerTableau();
  });

  inputTheme.addEventListener("keyup", filtrerTableau);
  selectEtat.addEventListener("change", filtrerTableau);
  dateEndInput.addEventListener("change", filtrerTableau);

  resetBtn.addEventListener("click", (e) => {
    e.preventDefault();

    inputTheme.value = "";
    selectEtat.value = "";
    selectDateMode.value = "";
    dateStartInput.value = "";
    dateEndInput.value = "";
    if (inputGroupDateEnd) inputGroupDateEnd.style.display = "none";
    andLabel.style.display = "none";
    filtrerTableau();
  });
});
