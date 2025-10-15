const regiuni = {
    "Muntenia": ["Prahova", "Dâmbovița", "Argeș", "Buzău", "Giurgiu", "Călărași", "Ialomița", "Teleorman", "Ilfov", "București"],
    "Moldova": ["Iași", "Bacău", "Vaslui", "Neamț", "Suceava", "Botoșani", "Galați", "Vrancea"],
    "Transilvania": ["Cluj", "Brașov", "Sibiu", "Alba", "Mureș", "Harghita", "Covasna", "Hunedoara", "Bistrița-Năsăud", "Sălaj"],
    "Banat": ["Timiș", "Caraș-Severin"],
    "Crisana": ["Arad", "Bihor"],
    "Maramures": ["Maramures", "Satu Mare"],
    "Bucovina": ["Suceava", "Botoșani"],
    "Dobrogea": ["Constanța", "Tulcea"],
    "Oltenia": ["Dolj", "Olt", "Vâlcea", "Gorj", "Mehedinți"]
};

function selectRegion(regionName) {
    const judete = regiuni[regionName];
    const container = document.getElementById("judete");

    if (judete) {
        let content = `<h3>Județe din ${regionName}:</h3><ul>`;
        for (const judet of judete) {
            content += `<li><button class="btn" onclick="afiseazaPartii('${judet}')">${judet}</button></li>`;
        }
        content += "</ul>";
        container.innerHTML = content;
    } else {
        container.innerHTML = "<p>Regiunea nu a fost găsită.</p>";
    }
}

function afiseazaPartii(judet) {
    const container = document.getElementById("judete");

    fetch(`fetch_ski_areas.php?judet=${encodeURIComponent(judet)}`)
        .then(response => response.text())
        .then(data => {
            container.innerHTML = data;
        })
        .catch(error => {
            console.error("Eroare la încărcarea domeniilor schiabile:", error);
            container.innerHTML = "<p>Eroare la încărcarea datelor.</p>";
        });
}

function selectRegionFromClick(event) {
    alert("Această funcție va fi implementată în viitor prin click pe hartă.");
}
