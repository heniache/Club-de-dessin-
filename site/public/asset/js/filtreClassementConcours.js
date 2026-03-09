function filterTable() {
    const nameInput = document.getElementById("filterName").value.toLowerCase();
    const ageInput = document.getElementById("filterAge").value.toString();
    const table = document.getElementById("tableClassement");
    
    if (!table) return;

    const tbody = table.getElementsByTagName("tbody")[0];
    const tr = tbody.getElementsByTagName("tr");

    for (let i = 0; i < tr.length; i++) {
        const tdName = tr[i].getElementsByTagName("td")[2];
        const tdAge = tr[i].getElementsByTagName("td")[3];

        if (tdName && tdAge) {
            const nameValue = tdName.textContent || tdName.innerText;
            const ageValue = tdAge.textContent || tdAge.innerText;

            const matchesName = nameValue.toLowerCase().indexOf(nameInput) > -1;
            const matchesAge = ageInput === "" || ageValue.indexOf(ageInput) > -1;

            if (matchesName && matchesAge) {
                tr[i].style.display = ""; 
            } else {
                tr[i].style.display = "none"; 
            }
        }
    }
}

function sortTable() {
    const table = document.getElementById("tableClassement");
    
    if (!table) return;

    const tbody = table.querySelector("tbody");
    const rows = Array.from(tbody.querySelectorAll("tr"));
    const order = document.getElementById("sortOrder").value;

    rows.sort((rowA, rowB) => {
        const badgeA = rowA.querySelector(".badge-rang"); 
        const badgeB = rowB.querySelector(".badge-rang");

        const rankA = badgeA ? parseInt(badgeA.innerText.trim()) : 0;
        const rankB = badgeB ? parseInt(badgeB.innerText.trim()) : 0;

        if (order === "asc") {
            return rankA - rankB; 
        } else {
            return rankB - rankA; 
        }
    });
    rows.forEach(row => tbody.appendChild(row));
}

function retour() {
    if (document.referrer && window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = 'accueil.php';
    }
}

