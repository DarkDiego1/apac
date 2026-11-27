let sits = {};
const pags = {
    "Terapia de lenguaje": "lenguaje.html",
    "Fisioterapia": "fisioterapia.html",
    "Estimulación temprana": "estimulacion.html"
};
const imgs = {
    "Fisioterapia": "img/terapias/fisioterapia.jpg",
    "Terapia ocupacional": "img/terapias/ocupacional.jpg",
    "Hidroterapia": "img/terapias/hidroterapia.jpg",
    "Terapia de lenguaje": "img/terapias/lenguaje.jpg",
    "Estimulación temprana": "img/terapias/estimulacion_temprana.jpg",
    "Fisioterapia infantil": "img/terapias/fisioterapia_infantil.jpg",
    "Orientación a padres": "img/terapias/orientacion_padres.jpg",
    "Comunicación alternativa": "img/terapias/comunicacion_alternativa.jpg",
    "Equinoterapia": "img/terapias/equinoterapia.jpg",
    "Terapia psicopedagógica": "img/terapias/psicopedagogica.jpg",
    "Terapia conductual": "img/terapias/conductual.jpg",
    "Estimulación cognitiva": "img/terapias/cognitiva.jpg",
    "Habilidades para la vida diaria": "img/terapias/habilidades_vida.jpg",
    "Capacitación para el autoempleo": "img/terapias/autoempleo.jpg",
    "Habilidades digitales": "img/terapias/habilidades_digitales.jpg",
    "Psicoterapia individual": "img/terapias/psicoterapia.jpg",
    "Orientación familiar": "img/terapias/orientacion_familiar.jpg",
    "Grupo de apoyo": "img/terapias/grupo_apoyo.jpg"
};
const todas = ["09:00", "10:00", "11:00", "12:00", "13:00", "14:00"];

function esc(s) {
    s = String(s);
    s = s.replace(/&/g, "&amp;");
    s = s.replace(/</g, "&lt;");
    s = s.replace(/>/g, "&gt;");
    s = s.replace(/"/g, "&quot;");
    return s;
}

function pic(t) {
    let p = document.getElementById("pic");
    if (imgs[t]) {
        p.src = imgs[t];
        p.style.display = "block";
    } else {
        p.style.display = "none";
    }
}

function ver() {
    let lista = sits[document.getElementById("sit").value];
    let ter = document.getElementById("ter");
    ter.innerHTML = "";

    if (!lista) {
        document.getElementById("sug").hidden = true;
        return;
    }

    let html = "";
    for (let i = 0; i < lista.length; i++) {
        let t = lista[i];
        let marca = "";
        if (i == 0) {
            marca = "checked";
        }
        let mas = "";
        if (pags[t]) {
            mas = `<a class="more" href="${pags[t]}" target="_blank">Más información</a>`;
        }
        html += `
            <div class="opt">
                <label>
                    <input type="radio" name="ter" value="${esc(t)}" onclick="pic(this.value)" ${marca} required>
                    ${esc(t)}
                </label>
                ${mas}
            </div>`;
    }
    ter.innerHTML = html;
    document.getElementById("sug").hidden = false;
    pic(lista[0]);
}

function fmt(d) {
    let m = String(d.getMonth() + 1).padStart(2, "0");
    let dia = String(d.getDate()).padStart(2, "0");
    return d.getFullYear() + "-" + m + "-" + dia;
}

function citaToggle() {
    let on = document.getElementById("quiere").checked;
    document.getElementById("cita").hidden = !on;
    document.getElementById("fecha").required = on;
    document.getElementById("hora").required = on;
}

function horas() {
    let f = document.getElementById("fecha").value;
    let sel = document.getElementById("hora");

    if (f == "") {
        sel.innerHTML = "<option value=''>Elige una fecha</option>";
        return;
    }

    let dia = new Date(f + "T00:00:00").getDay();
    if (dia == 0 || dia == 6) {
        sel.innerHTML = "<option value=''>Solo de lunes a viernes</option>";
        return;
    }

    fetch("horas.php?fecha=" + f)
        .then((r) => r.json())
        .then((ocu) => {
            let html = "";
            for (let h of todas) {
                if (!ocu.includes(h)) {
                    html += `<option value="${h}">${h}</option>`;
                }
            }
            if (html == "") {
                html = "<option value=''>Sin horarios disponibles</option>";
            } else {
                html = "<option value=''>Elige una hora</option>" + html;
            }
            sel.innerHTML = html;
        });
}

let man = new Date();
man.setDate(man.getDate() + 1);
document.getElementById("fecha").min = fmt(man);

fetch("data/therapies.json")
    .then((r) => r.json())
    .then((d) => {
        sits = d;
        for (let s in d) {
            document.getElementById("sit").innerHTML += "<option>" + s + "</option>";
        }
    });

fetch("records.php", { cache: "no-store" })
    .then((r) => r.json())
    .then((lista) => {
        let html = "";
        for (let r of lista) {
            let tag = `<span class="tag">${esc(r.ter)}</span>`;
            if (pags[r.ter]) {
                tag = `<a class="tag" href="${pags[r.ter]}" target="_blank">${esc(r.ter)}</a>`;
            }
            html += `
                <div class="card">
                    <h3>${esc(r.fam)}</h3>
                    <div class="sub">${esc(r.parent)} · ${esc(r.edad)} años · ${esc(r.fecha)}</div>
                    <p><b>Situación:</b> ${esc(r.sit)}</p>
                    <p><b>Condición:</b> ${esc(r.cond)}</p>
                    <p><b>Necesita ayuda:</b> ${esc(r.ayuda)}</p>
                    ${tag}
                </div>`;
        }
        if (html == "") {
            html = "<p class='empty'>Aún no hay registros.</p>";
        }
        document.getElementById("hist").innerHTML = html;
    });
