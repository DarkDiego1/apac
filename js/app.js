let sits = {};
let catActual = "todas";
let verTodas = false;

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

const catalogo = [
    {
        n: "Fisioterapia",
        cat: "Motriz y física",
        sit: "Parálisis cerebral",
        desc: "Ejercicios terapéuticos guiados para mejorar el control muscular, la postura, el equilibrio y la movilidad funcional en el día a día.",
        enfoque: "Fuerza, postura y marcha"
    },
    {
        n: "Terapia de lenguaje",
        cat: "Lenguaje y desarrollo",
        sit: "Retraso del lenguaje",
        desc: "Estimulación del habla, la comprensión, la articulación y las habilidades comunicativas para expresarse con mayor seguridad.",
        enfoque: "Habla, vocabulario y comprensión"
    },
    {
        n: "Estimulación temprana",
        cat: "Lenguaje y desarrollo",
        sit: "Bebé con retraso en el desarrollo",
        desc: "Actividades lúdicas y sensoriales diseñadas para impulsar el desarrollo motor, cognitivo y afectivo durante los primeros años de vida.",
        enfoque: "Desarrollo integral en bebés"
    },
    {
        n: "Terapia ocupacional",
        cat: "Motriz y física",
        sit: "Parálisis cerebral",
        desc: "Entrenamiento en motricidad fina, coordinación y adaptaciones prácticas para lograr mayor independencia al vestirse, comer o escribir.",
        enfoque: "Autonomía y motricidad fina"
    },
    {
        n: "Hidroterapia",
        cat: "Motriz y física",
        sit: "Parálisis cerebral",
        desc: "Rehabilitación en agua tibia que reduce el impacto en las articulaciones, favorece la relajación muscular y facilita movimientos asistidos.",
        enfoque: "Relajación y movilidad en agua"
    },
    {
        n: "Terapia psicopedagógica",
        cat: "Aprendizaje y autonomía",
        sit: "Problemas de aprendizaje",
        desc: "Acompañamiento educativo especializado para fortalecer la lectura, escritura, atención y estrategias de estudio acordes a cada ritmo.",
        enfoque: "Inclusión y refuerzo escolar"
    },
    {
        n: "Fisioterapia infantil",
        cat: "Motriz y física",
        sit: "Bebé con retraso en el desarrollo",
        desc: "Atención física adaptada para niñas y niños que acompaña hitos motores como sostener la cabeza, sentarse, gatear y caminar.",
        enfoque: "Hitos motores en la infancia"
    },
    {
        n: "Equinoterapia",
        cat: "Motriz y física",
        sit: "Discapacidad motriz",
        desc: "Terapia asistida con caballos cuyo movimiento rítmico estimula el equilibrio, el tono muscular, la coordinación y la confianza personal.",
        enfoque: "Equilibrio y estimulación postural"
    },
    {
        n: "Comunicación alternativa",
        cat: "Lenguaje y desarrollo",
        sit: "Retraso del lenguaje",
        desc: "Uso de pictogramas, tableros, señas y apoyos visuales para establecer una comunicación efectiva cuando el habla es limitada.",
        enfoque: "Sistemas visuales y señas"
    },
    {
        n: "Estimulación cognitiva",
        cat: "Aprendizaje y autonomía",
        sit: "Problemas de aprendizaje",
        desc: "Ejercicios estructurados para ejercitar la memoria, la atención, el razonamiento lógico y la resolución de problemas cotidianos.",
        enfoque: "Memoria, atención y lógica"
    },
    {
        n: "Terapia conductual",
        cat: "Aprendizaje y autonomía",
        sit: "Discapacidad intelectual",
        desc: "Estrategias positivas para fomentar hábitos saludables, autorregulación emocional y habilidades de convivencia en casa y escuela.",
        enfoque: "Conducta y habilidades sociales"
    },
    {
        n: "Habilidades para la vida diaria",
        cat: "Aprendizaje y autonomía",
        sit: "Joven o adulto que busca autonomía",
        desc: "Práctica guiada de rutinas cotidianas como organización personal, manejo del tiempo, autocuidado y desenvolvimiento en comunidad.",
        enfoque: "Independencia en jóvenes y adultos"
    },
    {
        n: "Capacitación para el autoempleo",
        cat: "Aprendizaje y autonomía",
        sit: "Joven o adulto que busca autonomía",
        desc: "Formación práctica en oficios, talleres productivos y competencias laborales para impulsar la inclusión económica y personal.",
        enfoque: "Inclusión laboral y talleres"
    },
    {
        n: "Habilidades digitales",
        cat: "Aprendizaje y autonomía",
        sit: "Joven o adulto que busca autonomía",
        desc: "Aprendizaje de herramientas informáticas básicas, uso seguro de tecnología y recursos digitales útiles para el estudio y el trabajo.",
        enfoque: "Cómputo y herramientas digitales"
    },
    {
        n: "Orientación a padres",
        cat: "Apoyo familiar",
        sit: "Bebé con retraso en el desarrollo",
        desc: "Asesoría práctica para madres, padres y cuidadores sobre rutinas en casa, estimulación diaria y acompañamiento en cada etapa.",
        enfoque: "Guía práctica para cuidadores"
    },
    {
        n: "Psicoterapia individual",
        cat: "Apoyo familiar",
        sit: "Apoyo emocional y familiar",
        desc: "Espacio confidencial de acompañamiento psicológico para fortalecer la autoestima, el manejo emocional y el bienestar personal.",
        enfoque: "Bienestar emocional individual"
    },
    {
        n: "Orientación familiar",
        cat: "Apoyo familiar",
        sit: "Apoyo emocional y familiar",
        desc: "Sesiones enfocadas en fortalecer la comunicación, organización y red de apoyo dentro de la familia ante los retos del cuidado.",
        enfoque: "Dinámica y acompañamiento familiar"
    },
    {
        n: "Grupo de apoyo",
        cat: "Apoyo familiar",
        sit: "Apoyo emocional y familiar",
        desc: "Encuentros guiados con otras familias para compartir experiencias, aprender en comunidad y recibir contención emocional.",
        enfoque: "Comunidad y experiencias compartidas"
    }
];

const infoTer = {};
for (let item of catalogo) {
    infoTer[item.n] = item;
}

const todas = ["09:00", "10:00", "11:00", "12:00", "13:00", "14:00"];

function esc(s) {
    s = String(s);
    s = s.replace(/&/g, "&amp;");
    s = s.replace(/</g, "&lt;");
    s = s.replace(/>/g, "&gt;");
    s = s.replace(/"/g, "&quot;");
    return s;
}

function mostrarDesc(t) {
    let box = document.getElementById("ter-desc");
    let info = infoTer[t];
    if (!box) {
        return;
    }
    if (!info) {
        box.hidden = true;
        box.innerHTML = "";
        return;
    }
    box.innerHTML = `
        <div class="ter-desc-title">¿En qué consiste ${esc(info.n)}?</div>
        <p>${esc(info.desc)}</p>
        <div class="ter-desc-meta"><strong>Enfoque:</strong> ${esc(info.enfoque)} · <strong>Área:</strong> ${esc(info.cat)}</div>`;
    box.hidden = false;
}

function pic(t) {
    let p = document.getElementById("pic");
    mostrarDesc(t);
    if (imgs[t]) {
        p.src = imgs[t];
        p.style.display = "block";
    } else {
        p.style.display = "none";
    }
}

function renderTerapias() {
    let grid = document.getElementById("ter-grid");
    let wrap = document.getElementById("ter-more-wrap");
    let btnMore = document.getElementById("ter-more");
    if (!grid) {
        return;
    }

    let lista = catActual === "todas"
        ? catalogo
        : catalogo.filter((item) => item.cat === catActual);

    let limite = catActual === "todas" && !verTodas ? 6 : lista.length;
    let visibles = lista.slice(0, limite);

    let html = "";
    for (let item of visibles) {
        let guia = pags[item.n]
            ? `<a class="more" href="${pags[item.n]}" target="_blank">Ver guía</a>`
            : "";
        html += `
            <article class="ter-card">
                <span class="ter-cat">${esc(item.cat)}</span>
                <h3>${esc(item.n)}</h3>
                <p>${esc(item.desc)}</p>
                <div class="ter-meta"><strong>Enfoque:</strong> ${esc(item.enfoque)}</div>
                <div class="ter-actions">
                    <button type="button" class="ter-pick" data-sit="${esc(item.sit)}" data-ter="${esc(item.n)}">Elegir y registrar</button>
                    ${guia}
                </div>
            </article>`;
    }
    grid.innerHTML = html;

    if (wrap && btnMore) {
        if (catActual === "todas" && lista.length > 6) {
            wrap.hidden = false;
            btnMore.textContent = verTodas
                ? "Mostrar menos terapias"
                : "Ver todas las terapias (" + lista.length + ")";
        } else {
            wrap.hidden = true;
        }
    }
}

function elegirTerapia(sit, ter) {
    let sel = document.getElementById("sit");
    if (sel && sits[sit]) {
        sel.value = sit;
        ver();
        let radios = document.querySelectorAll('input[name="ter"]');
        for (let r of radios) {
            if (r.value === ter) {
                r.checked = true;
                pic(ter);
                break;
            }
        }
    }
    let sec = document.getElementById("registro");
    if (sec) {
        sec.scrollIntoView({ behavior: "smooth" });
    }
    let fam = document.getElementById("fam");
    if (fam && fam.value === "") {
        setTimeout(() => fam.focus({ preventScroll: true }), 450);
    }
}

function ver() {
    let lista = sits[document.getElementById("sit").value];
    let ter = document.getElementById("ter");
    ter.innerHTML = "";

    if (!lista) {
        document.getElementById("sug").hidden = true;
        mostrarDesc("");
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

renderTerapias();

const tabsWrap = document.getElementById("ter-tabs");
if (tabsWrap) {
    tabsWrap.addEventListener("click", (ev) => {
        let btn = ev.target.closest(".ter-tab");
        if (!btn) {
            return;
        }
        catActual = btn.getAttribute("data-cat");
        for (let t of tabsWrap.querySelectorAll(".ter-tab")) {
            t.classList.toggle("active", t === btn);
        }
        renderTerapias();
    });
}

const terGrid = document.getElementById("ter-grid");
if (terGrid) {
    terGrid.addEventListener("click", (ev) => {
        let btn = ev.target.closest(".ter-pick");
        if (!btn) {
            return;
        }
        elegirTerapia(btn.getAttribute("data-sit"), btn.getAttribute("data-ter"));
    });
}

const btnMore = document.getElementById("ter-more");
if (btnMore) {
    btnMore.addEventListener("click", () => {
        verTodas = !verTodas;
        renderTerapias();
    });
}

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

const nav = document.querySelector(".topnav");
const navLinks = document.querySelectorAll('.topnav a[href^="#"]');
const secciones = Array.from(navLinks)
    .map((a) => document.querySelector(a.getAttribute("href")))
    .filter(Boolean);

for (let a of document.querySelectorAll(".topnav-links a")) {
    a.addEventListener("click", () => {
        if (nav) {
            nav.classList.remove("open");
        }
    });
}

function actualizarNav() {
    let actual = secciones[0];
    let pos = window.scrollY + 140;
    for (let s of secciones) {
        if (s.offsetTop <= pos) {
            actual = s;
        }
    }
    for (let a of navLinks) {
        a.classList.toggle("active", actual && a.getAttribute("href") === "#" + actual.id);
    }
}

window.addEventListener("scroll", actualizarNav, { passive: true });
