const apac = { nom: "APAC", lat: 23.175, lng: -102.8675 };

const coms = [
    { n: "Fresnillo (ciudad)", q: "Fresnillo, Zacatecas, México" },
    { n: "Plateros" },
    { n: "San José de Lourdes" },
    { n: "Río Florido" },
    { n: "Santiaguillo" },
    { n: "Valdecañas" },
    { n: "Santa Rosa" },
    { n: "Trujillo" },
    { n: "Saucito del Poleo" },
    { n: "Torreón de los Pastores" },
    { n: "Eréndira" },
    { n: "Morfín Chávez" },
    { n: "La Salada" },
    { n: "El Epazote" },
    { n: "Lázaro Cárdenas" },
    { n: "Abrego" },
    { n: "Sain Alto", q: "Sain Alto, Zacatecas, México" },
    { n: "Río Grande", q: "Río Grande, Zacatecas, México" }
];

const sel = document.getElementById("com");
const res = document.getElementById("res");
let capa = null;

const mapa = L.map("mapa").setView([apac.lat, apac.lng], 11);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap"
}).addTo(mapa);

L.marker([apac.lat, apac.lng]).addTo(mapa).bindPopup(apac.nom);

for (let i = 0; i < coms.length; i++) {
    sel.innerHTML += `<option value="${i}">${coms[i].n}</option>`;
}

function tiempo(min) {
    if (min < 60) {
        return min + " min";
    }
    return Math.floor(min / 60) + " h " + (min % 60) + " min";
}

function trazar(lat, lng, c) {
    let url = "https://router.project-osrm.org/route/v1/driving/" + lng + "," + lat + ";" + apac.lng + "," + apac.lat + "?overview=full&geometries=geojson";

    fetch(url)
        .then((r) => r.json())
        .then((d) => {
            if (!d.routes || d.routes.length == 0) {
                res.textContent = "No se encontró una ruta por carretera.";
                return;
            }

            let r = d.routes[0];
            let km = (r.distance / 1000).toFixed(1);
            let min = Math.round(r.duration / 60);

            if (capa) {
                mapa.removeLayer(capa);
            }
            capa = L.layerGroup().addTo(mapa);

            let linea = L.geoJSON(r.geometry, { style: { color: "#26a97b", weight: 5 } }).addTo(capa);
            L.marker([lat, lng]).addTo(capa).bindPopup(c.n);
            mapa.fitBounds(linea.getBounds());

            res.innerHTML = `<b>${c.n}</b> está a <b>${km} km</b> de APAC, aproximadamente <b>${tiempo(min)}</b> en auto.`;
        })
        .catch(() => {
            res.textContent = "No se pudo calcular la ruta. Intenta de nuevo.";
        });
}

function ruta() {
    let c = coms[sel.value];

    if (!c) {
        res.textContent = "Selecciona una comunidad.";
        return;
    }

    res.textContent = "Calculando ruta...";

    let q = c.q || (c.n + ", Fresnillo, Zacatecas, México");

    fetch("https://nominatim.openstreetmap.org/search?format=json&limit=1&q=" + encodeURIComponent(q))
        .then((r) => r.json())
        .then((d) => {
            if (d.length == 0) {
                res.textContent = "No se encontró esa comunidad en el mapa.";
                return;
            }
            trazar(d[0].lat, d[0].lon, c);
        })
        .catch(() => {
            res.textContent = "No se pudo buscar la comunidad. Intenta de nuevo.";
        });
}
