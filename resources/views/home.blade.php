<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Robertovy Vánoce</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <meta name="description" content="Vánoční soutěž SPNK × Philips: najdi 5 Robertových stop na webu, slož heslo a vyber si výhru.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800;900&family=Oswald:wght@500;600;700&family=Caveat:wght@600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="top">
    <div class="wrap">
        <a class="brand" href="https://www.spnk.cz/" target="_blank" rel="noopener"><b>Strojnické průkazy na klíč</b><small>Vánoční soutěž × Philips</small></a>
        <a class="top-cta" href="#soutez">Mám heslo</a>
    </div>
</div>

<header class="hero">
    <canvas id="snow" aria-hidden="true"></canvas>
    <svg class="lights" viewBox="0 0 1200 46" preserveAspectRatio="none" aria-hidden="true">
        <path class="wire" d="M0 6 Q75 30 150 6 T300 6 T450 6 T600 6 T750 6 T900 6 T1050 6 T1200 6"/>
        <g>
            <ellipse class="bulb" cx="75" cy="27" rx="6" ry="9" fill="#C8202F"/>
            <ellipse class="bulb" cx="225" cy="27" rx="6" ry="9" fill="#F39433"/>
            <ellipse class="bulb" cx="375" cy="27" rx="6" ry="9" fill="#3FB06E"/>
            <ellipse class="bulb" cx="525" cy="27" rx="6" ry="9" fill="#FFE7A3"/>
            <ellipse class="bulb" cx="675" cy="27" rx="6" ry="9" fill="#C8202F"/>
            <ellipse class="bulb" cx="825" cy="27" rx="6" ry="9" fill="#F39433"/>
            <ellipse class="bulb" cx="975" cy="27" rx="6" ry="9" fill="#3FB06E"/>
            <ellipse class="bulb" cx="1125" cy="27" rx="6" ry="9" fill="#FFE7A3"/>
        </g>
    </svg>
    <div class="wrap hero-grid">
        <div>
            <span class="badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F39433" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M4.9 6.5l14.2 11M19.1 6.5L4.9 17.5"/><path d="M9.5 3.5L12 6l2.5-2.5M9.5 20.5L12 18l2.5 2.5"/></svg><span id="endline">Soutěž běží 1.–14. 12. 2026 do 15:00</span></span>
            <h1>Robert poztrácel <em>vánoční nadílku</em></h1>
            <p class="sub">Najdi <strong>5 Robertových vánočních stop</strong>, slož heslo a hraj o jednu ze <strong>čtyř cen Philips</strong>.</p>
            <p class="quote">„5 stop, 5 písmen. Najdeš je?“</p>
            <div class="ctas">
                <a class="btn btn-primary" href="https://www.spnk.cz/" target="_blank" rel="noopener">Jdu hledat <span aria-hidden="true">→</span></a>
                <a class="btn btn-ghost" href="#jak-hrat">Jak to funguje</a>
            </div>
        </div>
        <div class="tag-stage">
            <a class="tag2" href="#jak-hrat" aria-label="Robertova vánoční stopa. Našels mě? Klikni. Ukázat, jak hrát">
        <span class="tag2-swing">
          <svg class="tag2-svg" viewBox="0 0 320 430" aria-hidden="true">
            <defs>
              <linearGradient id="paper" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#FBF3E2"/><stop offset=".55" stop-color="#F3E6CC"/><stop offset="1" stop-color="#E7D5B2"/>
              </linearGradient>
              <filter id="grain" x="0" y="0" width="100%" height="100%">
                <feTurbulence type="fractalNoise" baseFrequency=".9" numOctaves="2" seed="4" result="n"/>
                <feColorMatrix in="n" type="matrix" values="0 0 0 0 .45  0 0 0 0 .35  0 0 0 0 .2  0 0 0 .07 0"/>
                <feComposite in2="SourceGraphic" operator="in"/>
              </filter>
            </defs>
            <path d="M160 70 C140 40 120 20 100 0" fill="none" stroke="#C8202F" stroke-width="5" stroke-linecap="round"/>
            <path id="tagShape" d="M112 30 L208 30 Q216 30 222 36 L300 114 Q306 120 306 128 L306 404 Q306 418 292 418 L28 418 Q14 418 14 404 L14 128 Q14 120 20 114 L98 36 Q104 30 112 30Z" fill="url(#paper)" stroke="#D9C49C" stroke-width="2"/>
            <path d="M112 30 L208 30 Q216 30 222 36 L300 114 Q306 120 306 128 L306 404 Q306 418 292 418 L28 418 Q14 418 14 404 L14 128 Q14 120 20 114 L98 36 Q104 30 112 30Z" filter="url(#grain)" fill="#fff"/>
            <circle cx="160" cy="84" r="20" fill="#C8202F"/><circle cx="160" cy="84" r="20" fill="none" stroke="#9E1422" stroke-width="2"/>
            <circle cx="160" cy="84" r="10" fill="#1E2B4F"/>
            <path d="M160 84 C150 60 132 40 118 24" fill="none" stroke="#C8202F" stroke-width="5" stroke-linecap="round"/>
            <g transform="translate(222 38) scale(1.15)">
            <g class="holly-g">
              <path class="leaf" d="M44 34 C34 22 22 22 6 26 C12 30 10 34 4 38 C12 40 14 44 12 50 C22 44 30 44 44 34Z"/>
              <path class="vein" d="M44 34 C30 34 18 36 8 38"/>
              <path class="leaf" d="M46 34 C56 20 68 16 86 18 C80 23 82 27 88 31 C80 34 78 38 80 44 C70 40 60 42 46 34Z"/>
              <path class="vein" d="M46 34 C60 30 72 28 84 30"/>
              <path class="leaf" d="M45 36 C40 48 42 62 50 76 C53 69 57 68 63 69 C60 61 62 57 68 53 C58 50 52 44 45 36Z"/>
              <circle class="berry" cx="42" cy="38" r="6.5"/><circle class="berry" cx="53" cy="40" r="6"/><circle class="berry" cx="46" cy="48" r="6"/>
              <circle cx="40" cy="36" r="1.8" fill="#fff" opacity=".7"/><circle cx="51" cy="38" r="1.6" fill="#fff" opacity=".7"/><circle cx="44" cy="46" r="1.6" fill="#fff" opacity=".7"/>
            </g>
            </g>
          </svg>
          <span class="tag2-text">
            <span class="t2-small">Robertova</span>
            <span class="t2-red">Vánoční stopa</span>
            <span class="t2-q">Našels mě?</span>
            <span class="t2-big">Klikni.</span>
          </span>
        </span>
            </a>
            <p class="tag2-cap">Takhle vypadá stopa, kterou hledáš.</p>
        </div>
    </div>
    <svg class="hills" viewBox="0 0 1200 90" preserveAspectRatio="none" aria-hidden="true">
        <g class="t2"><path d="M60 70 L80 30 L100 70Z M140 72 L168 18 L196 72Z M980 70 L1004 24 L1028 70Z M1080 72 L1100 36 L1120 72Z"/></g>
        <g class="t1"><path d="M110 74 L132 34 L154 74Z M1030 74 L1056 26 L1082 74Z M1140 74 L1158 42 L1176 74Z M20 74 L38 44 L56 74Z"/></g>
        <path class="s" d="M0 64 C200 50 380 84 600 70 C820 56 1000 82 1200 62 L1200 90 L0 90Z"/>
    </svg>
</header>

<section id="vyhry">
    <div class="wrap">
        <div class="head">
            <p class="eyebrow">Výhry od Philipsu</p>
            <h2>Tak co? Zuby, nebo chlupy?</h2>
            <p class="lead">Vyber si, co potřebuje větší zásah.<br>O každou cenu losujeme zvlášť.</p>
        </div>
        <div class="choice-grid">
            <article class="prize g">
                <svg class="ico" viewBox="0 0 56 56" aria-hidden="true"><rect x="22" y="4" width="12" height="48" rx="6" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--green)"/><rect x="25" y="8" width="6" height="10" rx="2" fill="var(--green)"/><circle cx="28" cy="34" r="3" fill="var(--orange)"/></svg>
                <div class="count">2×</div>
                <h3>Sonický kartáček Philips</h3>
                <p class="pitch">Protože bagrista může mít špinavý boty. Zuby nemusí.</p>
            </article>
            <div class="or" aria-hidden="true">NEBO</div>
            <article class="prize r">
                <svg class="ico" viewBox="0 0 56 56" aria-hidden="true"><path d="M20 22 h16 v26 a8 8 0 0 1 -16 0Z" fill="none" stroke="var(--red)" stroke-width="2.5"/><path d="M18 8 h20 v14 h-20Z" fill="none" stroke="var(--red)" stroke-width="2.5"/><path d="M21 8 v-3 M25 8 v-3 M29 8 v-3 M33 8 v-3" stroke="var(--red)" stroke-width="2"/><circle cx="28" cy="34" r="3" fill="var(--orange)"/></svg>
                <div class="count">2×</div>
                <h3>Philips Body Groomer</h3>
                <p class="pitch">Protože chlupy mají svoje hranice. A někdy je potřeba jim je ukázat.</p>
            </article>
        </div>
        <p class="camp">Vyber si svůj tábor. <strong><span class="z">Zuby</span> × <span class="c">Chlupy</span></strong>. V každém čekají dva výherci.</p>
    </div>
</section>

<section class="green-sec howto" id="jak-hrat">
    <div class="wrap">
        <div class="howto-head">
            <p class="eyebrow">Jak hrát</p>
            <h2>Projdi web, sbírej písmena</h2>
        </div>
        <ol class="steps">
            <li><span><strong>Najdi</strong>Na webu je schovaných 5 Robertových vánočních stop.</span></li>
            <li><span><strong>Rozklikni</strong>Každá ti dá jedno písmeno a navede tě k další.</span></li>
            <li><span><strong>Poskládej</strong>Písmena jsou zpřeházená. Slož z nich heslo.</span></li>
            <li><span><strong>Vyhraj</strong>Vrať se sem, napiš heslo a vyber si: zuby, nebo chlupy?</span></li>
        </ol>
        <p class="quote howto-quote">„Chtěli byste to jednodušší? To už bych vám to musel vyplnit sám.“</p>
    </div>
</section>

<div class="tape" role="presentation"></div>

<section class="finale" id="soutez">
    <svg class="lights" viewBox="0 0 1200 46" preserveAspectRatio="none" aria-hidden="true">
        <path class="wire" d="M0 6 Q75 30 150 6 T300 6 T450 6 T600 6 T750 6 T900 6 T1050 6 T1200 6"/>
        <g>
            <ellipse class="bulb" cx="75" cy="27" rx="6" ry="9" fill="#3FB06E"/>
            <ellipse class="bulb" cx="225" cy="27" rx="6" ry="9" fill="#C8202F"/>
            <ellipse class="bulb" cx="375" cy="27" rx="6" ry="9" fill="#FFE7A3"/>
            <ellipse class="bulb" cx="525" cy="27" rx="6" ry="9" fill="#F39433"/>
            <ellipse class="bulb" cx="675" cy="27" rx="6" ry="9" fill="#3FB06E"/>
            <ellipse class="bulb" cx="825" cy="27" rx="6" ry="9" fill="#C8202F"/>
            <ellipse class="bulb" cx="975" cy="27" rx="6" ry="9" fill="#FFE7A3"/>
            <ellipse class="bulb" cx="1125" cy="27" rx="6" ry="9" fill="#F39433"/>
        </g>
    </svg>
    <div class="wrap form-grid">
        <div class="form-side">
            <p class="kicker">Došel jsi až sem? Tak to dokaž.</p>
            <h2>Máš všech pět?</h2>
            <div class="ask-wrap">
                <p class="ask">Bez čeho by Robert nebyl Robert?</p>
                <svg class="holly ask-holly" viewBox="0 0 90 60" aria-hidden="true">
                    <path class="leaf" d="M44 34 C34 22 22 22 6 26 C12 30 10 34 4 38 C12 40 14 44 12 50 C22 44 30 44 44 34Z"/>
                    <path class="vein" d="M44 34 C30 34 18 36 8 38"/>
                    <path class="leaf" d="M46 34 C56 20 68 16 86 18 C80 23 82 27 88 31 C80 34 78 38 80 44 C70 40 60 42 46 34Z"/>
                    <path class="vein" d="M46 34 C60 30 72 28 84 30"/>
                    <circle class="berry" cx="42" cy="38" r="6"/><circle class="berry" cx="52" cy="40" r="5.5"/><circle class="berry" cx="46" cy="47" r="5.5"/>
                </svg>
            </div>
        </div>

        <form id="entry" data-submit-url="{{ route('contest-entries.store') }}" novalidate>
            <div id="formBody" style="display:grid;gap:18px">
                <div class="field code-field">
                    <label for="c1" class="code-label">Heslo z pěti stop</label>
                    <div class="code" id="code" role="group" aria-label="Heslo z pěti písmen">
                        <input type="text" id="c1" inputmode="text" maxlength="1" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="1. písmeno">
                        <input type="text" id="c2" inputmode="text" maxlength="1" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="2. písmeno">
                        <input type="text" id="c3" inputmode="text" maxlength="1" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="3. písmeno">
                        <input type="text" id="c4" inputmode="text" maxlength="1" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="4. písmeno">
                        <input type="text" id="c5" inputmode="text" maxlength="1" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="5. písmeno">
                    </div>
                    <input type="hidden" id="heslo" name="heslo">
                </div>
                <div class="field">
                    <label for="jmeno">Jméno a příjmení</label>
                    <input type="text" id="jmeno" name="jmeno" autocomplete="name" required>
                </div>
                <div class="field">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" autocomplete="email" required>
                    <span class="hint-s">Na tento e-mail tě kontaktujeme, pokud vyhraješ.</span>
                </div>
                <fieldset>
                    <legend class="legend">O co hraješ?</legend>
                    <div class="pick">
                        <label><input type="radio" name="vyhra" id="v-kartacek" value="kartacek" required><span class="p-t">Sonický kartáček</span><span class="p-s">Zuby</span></label>
                        <label><input type="radio" name="vyhra" id="v-groomer" value="groomer"><span class="p-t">Body Groomer</span><span class="p-s">Chlupy</span></label>
                    </div>
                </fieldset>
                <label class="check"><input type="checkbox" id="marketing"><span>Chci dostávat novinky, nabídky a informace o kurzech SPNK e-mailem. Souhlas mohu kdykoliv odvolat. <span class="hint-s">(Nepovinné, na soutěž to nemá vliv.)</span></span></label>
                <p class="err" id="formErr" role="alert" hidden></p>
                <button class="btn btn-primary" type="submit">Zařadit mě do slosování</button>
                <p class="consent">Odesláním formuláře potvrzuji, že jsem se seznámil/a s <a href="#pravidla" data-open-rules>úplnými pravidly soutěže</a>.</p>
            </div>
            <div class="win" id="ok" hidden tabindex="-1">
                <canvas id="confetti" aria-hidden="true"></canvas>
                <div class="code code-done" aria-hidden="true"><span>B</span><span>A</span><span>G</span><span>R</span><span>Y</span></div>
                <h3 class="win-title">No sláva. BAGRY.</h3>
                <p class="quote win-quote">„A já už se bál, že vám budu muset napovědět.“</p>
                <p class="win-main">Jsi ve slosování. Teď už jen drž palce.</p>
                <p class="win-meta">Hraješ o: <b id="okCat"></b><br>Losujeme po 14. 12. ve vánočním živém losování. Výherce kontaktujeme e-mailem.</p>
                <p class="hint-s">Mezitím se podívej, <a href="https://www.probagraky.cz/" target="_blank" rel="noopener">v čem choděj frajeři</a>.</p>
            </div>
        </form>
    </div>
</section>

<section class="green-sec" id="losovani">
    <div class="wrap">
        <div class="head">
            <p class="eyebrow">Losování</p>
            <h2>Žádný známý, žádný šméčka</h2>
        </div>
        <div class="draw-grid">
            <div><h3>Dvě skupiny</h3><p>Po skončení soutěže 14. 12. v 15:00 rozdělíme všechny správné odpovědi podle zvolené výhry na dvě skupiny – sonický kartáček a Body Groomer.</p></div>
            <div><h3>Vánoční živé losování</h3><p>E-mailové adresy všech platných soutěžících vytiskneme a vložíme do losování. Vše natočíme jako vánoční živé losování. Vylosujeme 2 výherce sonického kartáčku a 2 výherce Philips Body Groomeru.</p></div>
        </div>
        <div class="who-can" aria-label="Kdo může soutěžit"><span>Od 18 let</span><span>Doručovací adresa v ČR</span><span>Jedna účast na osobu</span><span>Výhru nelze směnit za peníze</span></div>
    </div>
</section>

<section class="rules" id="pravidla">
    <div class="wrap">
        <details id="rulesBox">
            <summary>Úplná pravidla soutěže</summary>
            <div class="body">
                <p><b>PRAVIDLA VÁNOČNÍ SOUTĚŽE SPNK × PHILIPS</b></p>

                <h3>1. Pořadatel soutěže</h3>
                <p>Pořadatelem soutěže je Strojnické průkazy na klíč s.r.o., IČO: 09982400, se sídlem Choceradská 6, 251 62 Svojetice u Prahy, provozovatel webových stránek www.SPNK.cz (dále jen „Pořadatel“).</p>
                <p>Společnost Philips poskytla ceny do soutěže. Není pořadatelem soutěže a neodpovídá za její organizaci, průběh ani vyhodnocení.</p>
                <p>Soutěž není žádným způsobem sponzorována, podporována, spravována ani spojena se společnostmi Meta Platforms, Inc., Facebook nebo Instagram. Veškeré informace poskytuje účastník Pořadateli, nikoli společnostem Facebook nebo Instagram.</p>

                <h3>2. Doba konání soutěže</h3>
                <p>Soutěž probíhá od 1. 12. 2026 do 14. 12. 2026 15:00.</p>
                <p>Soutěžní formuláře odeslané po ukončení soutěže nebudou do slosování zařazeny.</p>

                <h3>3. Kdo se může soutěže zúčastnit</h3>
                <p>Soutěže se může zúčastnit každá fyzická osoba starší 18 let s doručovací adresou na území České republiky.</p>
                <p>Ze soutěže jsou vyloučeni zaměstnanci Pořadatele a osoby, které se přímo podílely na přípravě nebo realizaci soutěže, a jejich osoby blízké.</p>
                <p>Každý soutěžící se může soutěže zúčastnit pouze jednou.</p>

                <h3>4. Jak soutěžit</h3>
                <p>Úkolem soutěžícího je najít na webových stránkách SPNK a na e-shopu Pro Bagráky celkem 5 Robertových vánočních stop.</p>
                <p>Každá stopa obsahuje jedno písmeno. Soutěžící musí najít všech pět písmen a správně z nich sestavit výsledné soutěžní heslo.</p>
                <p>Po nalezení hesla se soutěžící vrátí na soutěžní landing page, kde:</p>
                <ol>
                    <li>zadá své jméno a e-mailovou adresu,</li>
                    <li>vyplní správné soutěžní heslo,</li>
                    <li>zvolí si, o kterou kategorii výhry chce soutěžit – sonický kartáček Philips nebo Philips Body Groomer,</li>
                    <li>odešle soutěžní formulář.</li>
                </ol>
                <p>Do slosování budou zařazeni pouze soutěžící, kteří splní všechny podmínky soutěže a odešlou správné soutěžní heslo v době jejího konání.</p>
                <p>Správné heslo prosím nezveřejňujte v komentářích na Facebooku ani Instagramu, ať nezkazíte pátrání ostatním.</p>

                <h3>5. Výhry</h3>
                <p>Do soutěže jsou vloženy celkem čtyři výhry:</p>
                <ul><li>2× sonický kartáček Philips,</li><li>2× Philips Body Groomer.</li></ul>
                <p>Každý soutěžící si při odeslání formuláře zvolí pouze jednu kategorii výhry.</p>
                <p>Po skončení soutěže proběhnou dvě samostatná slosování. Ze soutěžících, kteří si zvolili sonický kartáček, budou vylosováni dva výherci. Ze soutěžících, kteří si zvolili Body Groomer, budou vylosováni další dva výherci. Celkem tedy budou vybráni 4 výherci.</p>
                <p>Výhru nelze směnit za peníze ani požadovat její nahrazení jinou cenou.</p>

                <h3>6. Losování a oznámení výherců</h3>
                <p>Výherci budou náhodně vylosováni ze všech platných soutěžních odpovědí.</p>
                <p>Losování proběhne po skončení soutěže a bude zaznamenáno na video. Výsledky mohou být následně zveřejněny na sociálních sítích SPNK.</p>
                <p>Výherce bude kontaktován prostřednictvím e-mailové adresy uvedené v soutěžním formuláři.</p>
                <p>Pokud výherce nebude reagovat do 5 pracovních dnů od prvního kontaktování, případně nebude možné výhru předat z důvodů na jeho straně, vyhrazuje si Pořadatel právo vylosovat náhradního výherce.</p>

                <h3>7. Předání výher</h3>
                <p>Způsob předání nebo zaslání výhry bude s každým výhercem dohodnut individuálně.</p>
                <p>Výherce je povinen poskytnout údaje nezbytné pro doručení výhry. Tyto údaje budou použity pouze za účelem předání výhry a splnění souvisejících povinností Pořadatele.</p>

                <h3>8. Ochrana osobních údajů</h3>
                <p>Odesláním soutěžního formuláře bere účastník na vědomí, že Pořadatel bude zpracovávat jeho osobní údaje v rozsahu nezbytném pro organizaci, administraci, vyhodnocení soutěže a předání výher.</p>
                <p>Správcem osobních údajů soutěžících je Pořadatel. Osobní údaje jsou zpracovávány za účelem organizace a vyhodnocení soutěže a předání výher na základě plnění smluvního vztahu vzniklého účastí v soutěži, plnění právních povinností a oprávněného zájmu Pořadatele na ochraně právních nároků a předcházení podvodům.</p>
                <p>Poskytnutí osobních údajů je podmínkou účasti v soutěži. Údaje budou uchovávány po dobu konání soutěže a následně 3 měsíce od jejího ukončení, nevyžaduje-li jejich delší uchování ochrana právních nároků nebo právní předpis.</p>
                <p>Za účelem zajištění transparentnosti vyhodnocení soutěže může Pořadatel zveřejnit křestní jméno a příjmení výherců na svých sociálních sítích, a to na základě svého oprávněného zájmu.</p>
                <p>Příjemci osobních údajů mohou být marketingová agentura, poskytovatelé hostingových, IT a e-mailových služeb a poskytovatelé doručovacích služeb.</p>
                <p>Zpracování údajů za účelem zasílání obchodních sdělení je založeno na samostatném dobrovolném souhlasu, který lze kdykoliv odvolat a jehož udělení není podmínkou účasti v soutěži.</p>
                <p>Soutěžící má za podmínek stanovených GDPR právo na přístup k osobním údajům, jejich opravu, výmaz, omezení zpracování, přenositelnost a právo vznést námitku proti zpracování založenému na oprávněném zájmu. Tato práva může uplatnit na e-mailové adrese miroslav.smid@spnk.cz. Soutěžící má rovněž právo podat stížnost u Úřadu pro ochranu osobních údajů (<a href="https://uoou.gov.cz/">www.uoou.gov.cz</a>).</p>

                <h3>9. Další podmínky</h3>
                <p>Pořadatel si vyhrazuje právo vyřadit ze soutěže účastníka, který poruší tato pravidla, uvede nepravdivé údaje, pokusí se soutěž technicky či jiným způsobem obejít nebo se bude snažit získat neoprávněnou výhodu.</p>
                <p>Pořadatel si v odůvodněných případech vyhrazuje právo soutěž změnit, zkrátit, prodloužit, přerušit nebo zrušit. Případné změny budou zveřejněny stejným způsobem jako tato pravidla.</p>
                <p>Pořadatel neodpovídá za technické problémy na straně účastníka, poskytovatele internetového připojení nebo třetích stran, které znemožní účast v soutěži.</p>
                <p>V případě sporu nebo nejasností týkajících se soutěže je rozhodující znění těchto úplných pravidel.</p>

                <h3>10. Závěrečné ustanovení</h3>
                <p>Účastí v soutěži soutěžící potvrzuje, že se s těmito pravidly seznámil a souhlasí s nimi.</p>
                <p class="upd">Tato pravidla jsou platná a účinná od 1.12.2026.</p>
            </div>
        </details>
    </div>
</section>

<footer>
    <div class="wrap">
        <span>Pořadatel: Strojnické průkazy na klíč s.r.o. · IČO 09982400 · Choceradská 6, 251 62 Svojetice · <a href="https://www.spnk.cz/" target="_blank" rel="noopener">spnk.cz</a></span>
        <span>Ceny do soutěže poskytl Philips</span>
    </div>
</footer>

<script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
