/* Sníh v hero – lehký canvas, vypne se při prefers-reduced-motion */
(function(){
    const c=document.getElementById("snow"); if(!c) return;
    const x=c.getContext("2d"); let w,h,flakes=[];
    const still=matchMedia("(prefers-reduced-motion: reduce)").matches;
    function size(){const r=c.getBoundingClientRect();const d=devicePixelRatio||1;w=r.width;h=r.height;c.width=w*d;c.height=h*d;x.setTransform(d,0,0,d,0,0);
        const n=Math.round(Math.min(90,w/14));flakes=Array.from({length:n},()=>({x:Math.random()*w,y:Math.random()*h,r:Math.random()*2.2+.6,s:Math.random()*.5+.25,d:Math.random()*Math.PI*2}));draw();}
    function draw(){x.clearRect(0,0,w,h);x.fillStyle="rgba(255,255,255,.75)";for(const f of flakes){x.beginPath();x.arc(f.x,f.y,f.r,0,7);x.fill();}}
    function tick(){for(const f of flakes){f.y+=f.s;f.d+=.01;f.x+=Math.sin(f.d)*.3;if(f.y>h+4){f.y=-4;f.x=Math.random()*w;}}draw();requestAnimationFrame(tick);}
    size();addEventListener("resize",size);if(!still)requestAnimationFrame(tick);
})();

/* ===== NASTAVENÍ (pro webaře) =====
   START_DATE / END_DATE: doba konání podle pravidel (1. 12. 2026 – 14. 12. 2026 15:00).
   PRIVACY_URL: odkaz na zásady ochrany osobních údajů SPNK – doplnit.
   Odeslání zpracovává Laravel; kontrola v prohlížeči je jen pro UX. */
const CONFIG = {
    START_DATE: "2026-12-01T00:00:00+01:00",
    END_DATE: "2026-12-14T15:00:00+01:00",
    PRIVACY_URL: "#",
    ANSWER_SHA256: "23e466be5d424e3694ac9f3591c18f37d1187ac3451faec7503c45796654e4dc"
};

const START = new Date(CONFIG.START_DATE), END = new Date(CONFIG.END_DATE);
(function endline(){
    const el = document.getElementById("endline"), now = new Date();
    if (now < START) { el.textContent = "Soutěž startuje 1. 12. 2026"; return; }
    if (now >= END) { el.textContent = "Soutěž skončila 14. 12. v 15:00"; return; }
    const days = Math.ceil((END - now) / 864e5);
    if (days <= 1) el.textContent = "Poslední den! Soutěž končí dnes v 15:00";
    else if (days <= 7) el.textContent = `Zbývá ${days} ${days<5?"dny":"dní"} · konec 14. 12. v 15:00`;
    else el.textContent = "Soutěž běží do 14. 12. 2026 do 15:00";
})();
const pl = document.getElementById("privacyLink");
if (CONFIG.PRIVACY_URL && CONFIG.PRIVACY_URL !== "#") { pl.href = CONFIG.PRIVACY_URL; pl.target = "_blank"; pl.rel = "noopener"; }
function openRules(){ const d = document.getElementById("rulesBox"); if (d) d.open = true; }
document.querySelectorAll("[data-open-rules]").forEach(a => a.addEventListener("click", openRules));
if (location.hash === "#pravidla") openRules();

async function sha256(s){
    const buf = await crypto.subtle.digest("SHA-256", new TextEncoder().encode(s));
    return [...new Uint8Array(buf)].map(b=>b.toString(16).padStart(2,"0")).join("");
}
const norm = s => s.normalize("NFD").replace(/[̀-ͯ]/g,"").replace(/[^a-z]/gi,"").toUpperCase();

const form = document.getElementById("entry");
const errEl = document.getElementById("formErr");
const heslo = document.getElementById("heslo");
const codeBox = document.getElementById("code");
const tiles = [...codeBox.querySelectorAll("input")];
function syncCode(){
    heslo.value = tiles.map(t=>t.value).join("");
    tiles.forEach(t=>t.classList.toggle("filled", !!t.value));
    codeBox.classList.remove("bad");
}
function fillFrom(i, text){
    const chars = norm(text).split("");
    let j = i;
    for (const ch of chars){ if (j >= tiles.length) break; tiles[j].value = ch; j++; }
    syncCode();
    (tiles[Math.min(j, tiles.length-1)]).focus();
}
tiles.forEach((t,i)=>{
    t.addEventListener("input", ()=>{
        const v = t.value; t.value = "";
        if (v) fillFrom(i, v); else syncCode();
    });
    t.addEventListener("keydown", e=>{
        if (e.key === "Backspace" && !t.value && i > 0){ e.preventDefault(); tiles[i-1].value = ""; tiles[i-1].focus(); syncCode(); }
        else if (e.key === "ArrowLeft" && i > 0){ e.preventDefault(); tiles[i-1].focus(); }
        else if (e.key === "ArrowRight" && i < tiles.length-1){ e.preventDefault(); tiles[i+1].focus(); }
    });
    t.addEventListener("paste", e=>{ e.preventDefault(); fillFrom(i, (e.clipboardData||window.clipboardData).getData("text")); });
    t.addEventListener("focus", ()=>t.select());
});
function firstEmptyTile(){ return tiles.find(t=>!t.value) || tiles[0]; }
function shakeCode(){ codeBox.classList.remove("shake"); void codeBox.offsetWidth; codeBox.classList.add("shake","bad"); }

function confetti(){
    if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const c = document.getElementById("confetti"), x = c.getContext("2d");
    const r = c.getBoundingClientRect(), d = devicePixelRatio||1;
    c.width = r.width*d; c.height = r.height*d; x.setTransform(d,0,0,d,0,0);
    const cols = ["#C8202F","#1E7B4C","#F39433","#FFE7A3","#2F6FD0"];
    const ps = Array.from({length:140},()=>({x:r.width/2,y:r.height*.25,vx:(Math.random()-.5)*9,vy:Math.random()*-9-3,s:Math.random()*6+4,a:Math.random()*6,va:(Math.random()-.5)*.3,c:cols[Math.random()*cols.length|0]}));
    let f = 0;
    (function step(){
        x.clearRect(0,0,r.width,r.height);
        for (const p of ps){ p.vy += .25; p.vx *= .99; p.x += p.vx; p.y += p.vy; p.a += p.va;
            x.save(); x.translate(p.x,p.y); x.rotate(p.a); x.fillStyle = p.c; x.fillRect(-p.s/2,-p.s/4,p.s,p.s/2); x.restore(); }
        if (++f < 150) requestAnimationFrame(step); else x.clearRect(0,0,r.width,r.height);
    })();
}

function fail(msg, focusEl){ errEl.textContent = msg; errEl.hidden = false; if(focusEl) focusEl.focus(); }

form.addEventListener("submit", async (e)=>{
    e.preventDefault();
    errEl.hidden = true;
    const jmeno = document.getElementById("jmeno");
    const email = document.getElementById("email");
    const vyhra = form.querySelector('input[name="vyhra"]:checked');

    const now = new Date();
    const testing = new URLSearchParams(location.search).has("test");
    if (!testing && now < START) return fail("Soutěž začíná 1. 12. 2026. Formulář do té doby nepřijímá odpovědi.");
    if (!testing && now >= END) return fail("Soutěž skončila 14. 12. v 15:00. Nové odpovědi už do slosování zařadit nemůžeme.");
    if (heslo.value.length !== 5) { shakeCode(); return fail("Heslo má pět písmen. Jedna stopa ti asi ještě chybí.", firstEmptyTile()); }
    if (jmeno.value.trim().split(/\s+/).length < 2) return fail("Vyplň jméno i příjmení, ať víme, komu výhru poslat.", jmeno);
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) return fail("E-mail nevypadá správně. Zkontroluj ho, jinak ti nedáme vědět o výhře.", email);
    if (heslo.value.length !== 5) { shakeCode(); return fail("Heslo má pět písmen. Jedna stopa ti asi ještě chybí.", firstEmptyTile()); }
    if (!vyhra) return fail("Vyber si: zuby, nebo chlupy?", document.getElementById("v-kartacek"));

    let correct = false;
    try { correct = (await sha256(norm(heslo.value))) === CONFIG.ANSWER_SHA256; } catch(_) { correct = false; }
    if (!correct) { shakeCode(); return fail("„Tohle není ono.“ Písmena máš možná dobře, jen v jiném pořadí. Zkus je přeházet.", tiles[0]); }

    const payload = {
        jmeno: jmeno.value.trim(), email: email.value.trim(), heslo: heslo.value,
        vyhra: vyhra.value, potvrzeni_pravidel: true,
        souhlas_marketing: document.getElementById("marketing").checked,
        cas: new Date().toISOString()
    };

    const submitUrl = new URL(form.dataset.submitUrl, location.origin);

    if (testing) {
        submitUrl.searchParams.set("test", "1");
    }
    try {
        const response = await fetch(submitUrl, {
            method: "POST",
            headers: {"Content-Type":"application/json", "Accept":"application/json", "X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify(payload)
        });
        if (!response.ok) {
            const result = await response.json();
            return fail(result.message || "Odeslání se nepovedlo. Zkus to prosím za chvíli znovu.");
        }
    } catch (_) { return fail("Odeslání se nepovedlo. Zkus to prosím za chvíli znovu."); }
    document.getElementById("okCat").textContent = vyhra.value === "kartacek" ? "Sonický kartáček" : "Body Groomer";
    document.getElementById("formBody").style.display = "none";
    const ok = document.getElementById("ok");
    ok.hidden = false;
    form.classList.add("won");
    ok.scrollIntoView({behavior: matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth", block:"center"});
    ok.focus({preventScroll:true});
    confetti();
});
