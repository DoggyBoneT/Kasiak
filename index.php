<!DOCTYPE html>
<html lang="pl" data-page="home">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>HashHouse – demo kasyna krypto</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#f4efe6;--panel:#fffaf0;--ink:#2a1d3a;--mute:#76688a;--line:#e0d6c4;--win:#0f8f84;--lose:#c2412f;--gold:#e0a21f;--goldink:#2a1d3a;--inp:#fff;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#1b1228;--panel:#271a38;--ink:#f3ebdb;--mute:#a597bb;--line:#3b2b52;--win:#35d0c2;--lose:#ff7a66;--gold:#f5b83d;--goldink:#1b1228;--inp:#1b1228}}
:root[data-theme="dark"]{--bg:#1b1228;--panel:#271a38;--ink:#f3ebdb;--mute:#a597bb;--line:#3b2b52;--win:#35d0c2;--lose:#ff7a66;--gold:#f5b83d;--goldink:#1b1228;--inp:#1b1228}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:"Instrument Sans",system-ui,sans-serif;font-size:15px;line-height:1.45}
h1,h2,.big{font-family:"Bricolage Grotesque","Instrument Sans",system-ui,sans-serif}
header{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--line)}
.logo{font-family:"Bricolage Grotesque",system-ui,sans-serif;font-weight:800;font-size:22px;letter-spacing:-.02em}
.logo i{font-style:normal;color:var(--gold)}
.wallet{display:flex;gap:8px;align-items:center}
select,input{background:var(--inp);color:var(--ink);border:1px solid var(--line);border-radius:8px;padding:9px 10px;font:inherit;min-width:0}
.bal{font-weight:600;font-size:17px;min-width:110px;text-align:right}
.demo{background:var(--gold);color:var(--goldink);text-align:center;padding:6px 12px;font-weight:600;font-size:13px}
main{min-width:0;max-width:1000px;width:100%;margin:0 auto;padding:18px 16px 40px}
.shell{display:grid;grid-template-columns:232px minmax(0,1fr);align-items:start}
.side{position:sticky;top:0;padding:16px 12px;border-right:1px solid var(--line);min-height:70vh}
.bals{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin:16px 0 8px;text-align:center}
.bals div{border:1px solid var(--line);border-radius:10px;padding:8px 4px;color:var(--mute);font-size:12px}
.bals b{display:block;color:var(--ink);font-size:16px}
.fcb{width:100%;padding:12px;border:0;border-radius:10px;background:var(--win);color:#fff;font:700 14px "Instrument Sans",sans-serif;cursor:pointer}
.fcb:disabled{opacity:.55;cursor:default}
.reel{position:relative;overflow:hidden;aspect-ratio:1/3;background:var(--bg);border:1px solid var(--line);border-radius:10px}
.strip{position:absolute;left:0;right:0;top:0}
.sy{aspect-ratio:1;display:flex;align-items:center;justify-content:center;font-size:clamp(26px,7vw,44px)}
.sy.w{background:var(--gold);animation:glow .5s ease-in-out 4 alternate}
@keyframes glow{to{filter:brightness(1.35)}}
@keyframes pop{0%{transform:scale(.6)}60%{transform:scale(1.18)}100%{transform:scale(1)}}
.kn.hit,.kn.miss{animation:pop .35s ease-out}
nav{display:flex;flex-direction:column;gap:4px}
nav button{text-align:left;padding:11px 14px;border:1px solid var(--line);background:transparent;color:var(--mute);border-radius:10px;font:600 15px "Instrument Sans",sans-serif;cursor:pointer}
nav button.on{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.game{display:grid;grid-template-columns:300px 1fr;gap:14px}
html[data-view=mobile] .game{grid-template-columns:minmax(0,1fr)}
.card{background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:16px}
label{display:block;color:var(--mute);font-size:13px;margin:12px 0 5px}
label:first-child{margin-top:0}
.row{display:flex;gap:6px}
.row input{flex:1}
.mini{padding:8px 12px;border:1px solid var(--line);background:transparent;color:var(--ink);border-radius:8px;cursor:pointer;font:600 14px "Instrument Sans",system-ui,sans-serif}
.btn{width:100%;margin-top:16px;padding:14px;border:0;border-radius:10px;background:var(--gold);color:var(--goldink);font:800 17px "Bricolage Grotesque",sans-serif;cursor:pointer}
.btn:disabled{opacity:.5;cursor:default}
.btn.alt{background:var(--win);color:#fff}
button:focus-visible,input:focus-visible,select:focus-visible,summary:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.stage{display:flex;flex-direction:column;justify-content:center;gap:18px;min-height:340px}
.big{font-size:clamp(56px,12vw,104px);font-weight:800;text-align:center;line-height:1;letter-spacing:-.04em}
.big.win{color:var(--win)}.big.lose{color:var(--lose)}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center}
.stats div{border:1px solid var(--line);border-radius:10px;padding:8px}
.stats b{display:block;font-size:17px}
.stats span{color:var(--mute);font-size:12px}
.track{position:relative;height:16px;border-radius:99px;margin:8px 4px}
.mark{position:absolute;top:-8px;width:4px;height:32px;background:var(--ink);border-radius:2px;transform:translateX(-2px);transition:left .35s cubic-bezier(.2,.8,.2,1)}
input[type=range]{width:100%;padding:0;accent-color:var(--gold)}
.seg{display:flex;gap:6px}
.seg button{flex:1}
.seg .mini.on{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.grid{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;max-width:420px;margin:0 auto;width:100%}
.tile{aspect-ratio:1;border-radius:12px;border:1px solid var(--line);background:var(--bg);font-size:26px;cursor:pointer;color:var(--ink)}
.tile:disabled{cursor:default}
.tile.gem{background:var(--win);color:#fff;border-color:var(--win)}
.tile.bomb{background:var(--lose);color:#fff;border-color:var(--lose)}
.tile.ghost{opacity:.45}
.msg{text-align:center;color:var(--mute);min-height:22px}
table{width:100%;border-collapse:collapse;font-size:14px}
td,th{padding:7px 6px;border-bottom:1px solid var(--line);text-align:left}
th{color:var(--mute);font-weight:500}
td.p{text-align:right;font-weight:600}.pos{color:var(--win)}.neg{color:var(--lose)}
details{margin-top:14px}
summary{cursor:pointer;font-weight:600}
code{word-break:break-all;font-size:12.5px;display:block;background:var(--bg);padding:6px 8px;border-radius:6px}
canvas{width:100%;max-width:400px;display:block;margin:0 auto}
#cres{font-size:clamp(40px,10vw,80px)}
.hand{display:flex;gap:6px;flex-wrap:wrap;justify-content:center;min-height:74px}
.cardc{width:50px;height:72px;border-radius:8px;background:#fffdf7;color:#222;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;font:700 19px "Bricolage Grotesque",sans-serif}
.cardc.r{color:#c2412f}.cardc.back{background:var(--ink);color:var(--bg)}
.kgrid{display:grid;grid-template-columns:repeat(8,1fr);gap:6px}
.kn{padding:10px 0;border:1px solid var(--line);background:var(--bg);color:var(--ink);border-radius:8px;font:600 14px "Instrument Sans",sans-serif;cursor:pointer}
.kn.sel{background:var(--ink);color:var(--bg)}.kn.hit{background:var(--win);color:#fff;border-color:var(--win)}.kn.miss{opacity:.5;border-color:var(--lose)}
.reels{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;max-width:440px;margin:0 auto;width:100%}
.cell{aspect-ratio:1;display:flex;align-items:center;justify-content:center;font-size:clamp(26px,8vw,44px);background:var(--bg);border:1px solid var(--line);border-radius:10px}
.cell.w{background:var(--gold)}
nav button:not(.on){border-color:transparent}
nav button::before{display:inline-block;width:26px}
nav [data-g=home]::before{content:"🏠"}
nav [data-g=dice]::before{content:"🎲"}nav [data-g=mines]::before{content:"💣"}nav [data-g=limbo]::before{content:"🚀"}nav [data-g=coin]::before{content:"🪙"}nav [data-g=plinko]::before{content:"🔻"}nav [data-g=bj]::before{content:"🃏"}nav [data-g=keno]::before{content:"🔢"}nav [data-g=slot]::before{content:"🎰"}
html[data-view=desktop] body{min-width:1000px}
html[data-view=mobile] body{max-width:480px;width:100%;overflow-x:hidden;margin:0 auto;border-left:1px solid var(--line);border-right:1px solid var(--line);min-height:100vh}
html[data-view=mobile] .shell{grid-template-columns:minmax(0,1fr)}
html[data-view=mobile] .side{min-width:0;position:static;border-right:0;border-bottom:1px solid var(--line);min-height:0;padding:10px 12px}
html[data-view=mobile] nav{flex-direction:row;overflow-x:auto}
html[data-view=mobile] nav button{flex:0 0 auto}
html[data-view=mobile] .bals{margin:10px 0 8px}
html[data-view=mobile] header{padding:10px 12px}
html[data-view=mobile] .wallet{flex-wrap:wrap;justify-content:flex-end}
.vt{display:flex;gap:4px}.vt .mini.on{background:var(--ink);color:var(--bg);border-color:var(--ink)}
@media(prefers-reduced-motion:reduce){.kn,.sy.w{animation:none!important}.strip{transition:none!important}}
html[data-page=home] main>:not(#lobby):not(.note){display:none}
html:not([data-page=home]) #lobby{display:none}
#lobby h2{margin:0 0 4px;font-size:28px;letter-spacing:-.02em}
#lobby>p{color:var(--mute);margin:0 0 18px}
.gtg{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px}
.gt{position:relative;overflow:hidden;border:0;border-radius:16px;padding:0;height:180px;color:#fff;text-align:left;cursor:pointer;background:linear-gradient(145deg,var(--a),var(--b));font-family:inherit;transition:transform .2s}
.gt:hover{transform:translateY(-3px)}
.gt::after{content:"";position:absolute;inset:auto 0 0 0;height:92px;background:linear-gradient(transparent,rgba(0,0,0,.6))}
.gt svg{position:absolute;inset:0;width:100%;height:100%}
.gt b,.gt span{position:absolute;left:14px;z-index:1}
.gt b{bottom:32px;font:800 22px "Bricolage Grotesque",sans-serif}
.gt span{bottom:12px;right:10px;font-size:12.5px;opacity:.92}
.hide{display:none}
.wrap{overflow-x:auto}
.note{color:var(--mute);font-size:13px;margin-top:20px}
@media(prefers-reduced-motion:reduce){.mark{transition:none}}
</style>
</head>
<body>
<header>
  <div class="logo">Hash<i>House</i></div>
  <div class="wallet">
    <select id="coin" aria-label="Waluta"><option>GC</option><option>SC</option></select>
    <div class="bal" id="bal">0</div>
    <div class="vt"><button class="mini" data-v="desktop" title="Wersja komputerowa" aria-label="Wersja komputerowa">💻</button><button class="mini" data-v="mobile" title="Wersja mobilna" aria-label="Wersja mobilna">📱</button></div><button class="mini" id="snd" aria-label="Dźwięk">🔊</button><button class="mini" id="reset" title="Przywróć 10 000 GC">Reset</button>
  </div>
</header>
<div class="demo">Wersja demo: GC (żetony) i SC (waluta nagród) to salda wirtualne, bez realnych wpłat i wypłat</div>
<div class="shell"><aside class="side">
<nav id="tabs">
  <button data-g="home" class="on">Lobby</button>
  <button data-g="dice">Dice</button>
  <button data-g="mines">Mines</button>
  <button data-g="limbo">Limbo</button>
  <button data-g="coin">Coinflip</button>
  <button data-g="plinko">Plinko</button>
  <button data-g="bj">Blackjack</button>
  <button data-g="keno">Keno</button>
  <button data-g="slot">Slot</button>
</nav>
<div class="bals"><div>GC<b id="bgc">0</b></div><div>SC<b id="bsc">0</b></div></div>
<button class="fcb" id="fc">Faucet</button>
</aside><main><section id="lobby"><h2>Lobby</h2><p>Wybierz grę. GC i SC to salda wirtualne (demo).</p><div class="gtg">
<button class="gt" data-go="dice" style="--a:#6d28d9;--b:#2563eb"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><g transform="rotate(-12 71 56)"><rect x="40" y="25" width="62" height="62" rx="12" fill="#fff"/><g fill="#4338ca"><circle cx="58" cy="42" r="5"/><circle cx="71" cy="56" r="5"/><circle cx="84" cy="70" r="5"/></g></g><g transform="rotate(10 131 76)"><rect x="100" y="45" width="62" height="62" rx="12" fill="#fff"/><g fill="#4338ca"><circle cx="118" cy="62" r="5"/><circle cx="144" cy="62" r="5"/><circle cx="118" cy="90" r="5"/><circle cx="144" cy="90" r="5"/></g></g></svg><b>Dice</b><span>Suwak i szansa</span></button>
<button class="gt" data-go="mines" style="--a:#0f172a;--b:#0f766e"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><g fill="#fff" fill-opacity=".22"><rect x="46" y="14" width="34" height="34" rx="7"/><rect x="83" y="14" width="34" height="34" rx="7"/><rect x="120" y="14" width="34" height="34" rx="7"/><rect x="46" y="51" width="34" height="34" rx="7"/><rect x="120" y="51" width="34" height="34" rx="7"/><rect x="46" y="88" width="34" height="34" rx="7"/><rect x="83" y="88" width="34" height="34" rx="7"/><rect x="120" y="88" width="34" height="34" rx="7"/></g><rect x="83" y="51" width="34" height="34" rx="7" fill="#34d399"/><polygon points="100,56 110,68 100,80 90,68" fill="#fff"/><circle cx="137" cy="31" r="11" fill="#111"/><path d="M137 15v6M137 41v6M121 31h6M147 31h6" stroke="#f87171" stroke-width="3"/></svg><b>Mines</b><span>Omijaj miny</span></button>
<button class="gt" data-go="limbo" style="--a:#be123c;--b:#f97316"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><polyline points="28,118 78,92 118,98 168,30" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><polygon points="176,16 182,44 154,38" fill="#fff"/><text x="30" y="54" fill="#fff" font-size="28" font-weight="800">1000×</text></svg><b>Limbo</b><span>Wybierz mnożnik</span></button>
<button class="gt" data-go="coin" style="--a:#1e3a8a;--b:#0ea5e9"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><circle cx="100" cy="68" r="50" fill="#fbbf24"/><circle cx="100" cy="68" r="39" fill="none" stroke="#b45309" stroke-width="4"/><text x="100" y="84" text-anchor="middle" font-size="46" font-weight="800" fill="#b45309">G</text></svg><b>Coinflip</b><span>Orzeł lub reszka</span></button>
<button class="gt" data-go="plinko" style="--a:#9d174d;--b:#7c3aed"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><g fill="#fff"><circle cx="100" cy="28" r="4"/><circle cx="82" cy="52" r="4"/><circle cx="118" cy="52" r="4"/><circle cx="64" cy="76" r="4"/><circle cx="100" cy="76" r="4"/><circle cx="136" cy="76" r="4"/><circle cx="46" cy="100" r="4"/><circle cx="82" cy="100" r="4"/><circle cx="118" cy="100" r="4"/><circle cx="154" cy="100" r="4"/></g><circle cx="91" cy="40" r="8" fill="#fbbf24"/></svg><b>Plinko</b><span>Spadająca kulka</span></button>
<button class="gt" data-go="bj" style="--a:#14532d;--b:#16a34a"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><g transform="rotate(-10 80 70)"><rect x="45" y="20" width="64" height="92" rx="8" fill="#fff"/><text x="55" y="48" font-size="22" font-weight="800" fill="#111">A♠</text></g><g transform="rotate(10 120 70)"><rect x="90" y="25" width="64" height="92" rx="8" fill="#fff"/><text x="100" y="53" font-size="22" font-weight="800" fill="#dc2626">K♥</text></g></svg><b>Blackjack</b><span>Wypłata 3:2</span></button>
<button class="gt" data-go="keno" style="--a:#0f766e;--b:#1d4ed8"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><g fill="#fff" fill-opacity=".28"><circle cx="45" cy="34" r="14"/><circle cx="83" cy="34" r="14"/><circle cx="159" cy="34" r="14"/><circle cx="45" cy="70" r="14"/><circle cx="121" cy="70" r="14"/><circle cx="159" cy="70" r="14"/><circle cx="45" cy="106" r="14"/><circle cx="83" cy="106" r="14"/><circle cx="159" cy="106" r="14"/></g><g fill="#34d399"><circle cx="121" cy="34" r="14"/><circle cx="83" cy="70" r="14"/><circle cx="121" cy="106" r="14"/></g></svg><b>Keno</b><span>Do 1000×</span></button>
<button class="gt" data-go="slot" style="--a:#7e22ce;--b:#db2777"><svg viewBox="0 0 200 190" preserveAspectRatio="xMidYMin slice"><g fill="#fff"><rect x="35" y="22" width="40" height="88" rx="8"/><rect x="80" y="22" width="40" height="88" rx="8"/><rect x="125" y="22" width="40" height="88" rx="8"/></g><g text-anchor="middle" font-size="44" font-weight="800"><text x="55" y="78" fill="#dc2626">7</text><text x="100" y="78" fill="#f59e0b">★</text><text x="145" y="78" fill="#dc2626">7</text></g></svg><b>Slot</b><span>Darmowe spiny</span></button>
</div></section>

<section class="game">
  <div class="card">
    <label for="bet">Stawka</label>
    <div class="row"><input id="bet" type="number" min="0" step="any"><button class="mini" id="half">½</button><button class="mini" id="dbl">2×</button></div>

    <div id="c-dice">
      <label>Wygrywasz, gdy wynik jest</label>
      <div class="seg"><button class="mini on" data-o="1">Powyżej</button><button class="mini" data-o="0">Poniżej</button></div>
      <label for="dt">Próg: <span id="dtv">50</span></label>
      <input id="dt" type="range" min="2" max="98" value="50">
    </div>
    <div id="c-mines" class="hide">
      <label for="mc">Liczba min (1–24)</label>
      <input id="mc" type="number" min="1" max="24" value="3">
      <div class="msg" id="nextm"></div>
    </div>
    <div id="c-limbo" class="hide">
      <label for="lt">Docelowy mnożnik</label>
      <input id="lt" type="number" min="1.01" max="1000" step="0.01" value="2">
    </div>
    <div id="c-coin" class="hide"><label>Wybierz stronę</label><div class="seg"><button class="mini on" data-c="0">Orzeł</button><button class="mini" data-c="1">Reszka</button></div><div class="msg">Wypłata 1.98×</div></div>
    <div id="c-plinko" class="hide"><label>Ryzyko (12 rzędów)</label><div class="seg"><button class="mini" data-r="0">Niskie</button><button class="mini on" data-r="1">Średnie</button><button class="mini" data-r="2">Wysokie</button></div></div>
    <div id="c-bj" class="hide"><div class="msg">Blackjack płaci 3:2, krupier staje na 17.</div><div class="seg hide" id="bjact"><button class="mini" id="bhit">Dobierz</button><button class="mini" id="bstd">Stój</button><button class="mini" id="bdbl">Podwój</button></div></div>
    <div id="c-keno" class="hide"><label>Ryzyko</label><div class="seg"><button class="mini" data-k="0">Niskie</button><button class="mini on" data-k="1">Średnie</button><button class="mini" data-k="2">Wysokie</button></div><div class="seg" style="margin-top:10px"><button class="mini" id="kclr">Wyczyść</button><button class="mini" id="krnd">Losuj 5</button></div><div class="msg" id="kinfo" style="text-align:left;margin-top:10px;font-size:13px"></div></div>
    <div id="c-slot" class="hide"><div class="msg" style="text-align:left;font-size:13px">10 linii, wygrana od 3 takich samych symboli od lewej. ⭐ w liczbie 3 lub więcej (gdziekolwiek) daje 10 darmowych spinów z wygraną ×2 i możliwością dokupienia kolejnych. Zwrot ok. 96% (symulacja, razem z darmowymi spinami).</div>
    </div>

    <button class="btn" id="go">Postaw</button>
    <button class="btn alt hide" id="cash">Wypłać</button>
  </div>

  <div class="card stage">
    <div id="s-dice">
      <div class="big" id="roll">–</div>
      <div class="track" id="track"><div class="mark" id="mark" style="left:50%"></div></div>
    </div>
    <div id="s-mines" class="hide"><div class="grid" id="grid"></div></div>
    <div id="s-limbo" class="hide"><div class="big" id="lres">1.00×</div></div>
    <div id="s-coin" class="hide"><div class="big" id="cres">?</div></div>
    <div id="s-plinko" class="hide"><canvas id="pc" width="400" height="330" aria-label="Plansza Plinko"></canvas></div>
    <div id="s-bj" class="hide"><div class="msg">Krupier: <b id="bjdt">–</b></div><div class="hand" id="bjd"></div><div class="hand" id="bjp"></div><div class="msg">Ty: <b id="bjpt">–</b></div></div>
    <div id="s-keno" class="hide"><div class="kgrid" id="kg"></div></div>
    <div id="s-slot" class="hide"><div class="reels" id="reels"></div></div>
    <div class="msg" id="msg">Ustaw stawkę i zacznij.</div>
    <div class="stats">
      <div><b id="st-m">–</b><span>Mnożnik</span></div>
      <div><b id="st-c">–</b><span>Szansa</span></div>
      <div><b id="st-w">–</b><span>Wypłata</span></div>
    </div>
  </div>
</section>

<div class="card" style="margin-top:14px">
  <strong>Historia</strong>
  <div class="wrap"><table><thead><tr><th>Gra</th><th>Wynik</th><th>Mnożnik</th><th style="text-align:right">Zysk</th></tr></thead><tbody id="hist"></tbody></table></div>
</div>

<div class="card" style="margin-top:14px">
  <details>
    <summary>Provably fair: sprawdź uczciwość losowania</summary>
    <label for="cs">Twój client seed</label>
    <input id="cs" style="width:100%">
    <label>Hash server seeda (zobowiązanie sprzed gry)</label>
    <code id="sh"></code>
    <label>Numer zakładu (nonce): <b id="nonce">0</b></label>
    <label>Poprzedni server seed (po zmianie jest jawny)</label>
    <code id="ps">–</code>
    <button class="mini" id="rot" style="margin-top:12px">Zmień server seed i ujawnij poprzedni</button>
    <p class="note">Wynik = HMAC-SHA256(server seed, „client seed:nonce:runda”). Pierwsze 4 bajty dzielone przez 2³² dają liczbę z przedziału [0, 1). Po ujawnieniu server seeda policzysz SHA-256 i porównasz z hashem pokazanym wcześniej, więc serwer nie mógł zmienić wyniku po zakładzie. Tu wszystko dzieje się w przeglądarce, ale mechanizm jest taki sam jak w prawdziwych kasynach krypto.</p>
  </details>
</div>
<p class="note">To prototyp edukacyjny. Uruchomienie kasyna na prawdziwe środki wymaga licencji hazardowej, weryfikacji wieku i tożsamości (KYC), narzędzi odpowiedzialnej gry oraz zgodności z prawem danego kraju. W Polsce online kasyno bez zezwolenia jest nielegalne.</p>
</main></div>

<script>
const $=s=>document.querySelector(s), enc=new TextEncoder();
const COINS={GC:{d:0,start:10000,step:100},SC:{d:2,start:1,step:0.1}};
const hex=b=>[...new Uint8Array(b)].map(x=>x.toString(16).padStart(2,'0')).join('');
const sha=async s=>hex(await crypto.subtle.digest('SHA-256',enc.encode(s)));
async function hmac(key,msg){const k=await crypto.subtle.importKey('raw',enc.encode(key),{name:'HMAC',hash:'SHA-256'},false,['sign']);return new Uint8Array(await crypto.subtle.sign('HMAC',k,enc.encode(msg)))}
const rand=()=>hex(crypto.getRandomValues(new Uint8Array(24)));
const S={coin:'GC',bal:{GC:10000,SC:1},game:'dice',over:true,server:rand(),hash:'',client:'hash-'+rand().slice(0,8),nonce:0,hist:[],busy:false};
const M={on:false,bet:0,mines:[],open:[],m:3,mult:1};

async function floats(round){const b=await hmac(S.server,`${S.client}:${S.nonce}:${round}`),o=[];
  for(let i=0;i<32;i+=4)o.push(b[i]/256+b[i+1]/65536+b[i+2]/16777216+b[i+3]/4294967296);return o}
const fmt=n=>n.toFixed(COINS[S.coin].d);
const msg=(t,c)=>{const e=$('#msg');e.textContent=t;e.style.color=c||''};
function upd(){$('#bal').textContent=fmt(S.bal[S.coin])+' '+S.coin;$('#nonce').textContent=S.nonce;$('#cs').value=S.client;$('#sh').textContent=S.hash;$('#bgc').textContent=Math.round(S.bal.GC).toLocaleString('pl-PL');$('#bsc').textContent=S.bal.SC.toFixed(2);save()}
function setCoin(c){S.coin=c;$('#bet').step=COINS[c].step;$('#bet').value=COINS[c].step;upd();calc()}
function bet(){return parseFloat($('#bet').value)}
function take(b){const bal=S.bal[S.coin];if(!(b>0)||b>bal+1e-12){msg('Zła stawka albo za mało środków.','var(--lose)');return false}
  S.bal[S.coin]=Math.max(0,bal-b);S.nonce++;upd();snd('click');return true}
function settle(game,b,pay,mult,res){S.bal[S.coin]+=pay;upd();snd(pay>b+1e-12?(mult>=10?'big':'win'):pay>=b-1e-12?'tick':'lose');
  S.hist.unshift({game,res,mult,profit:pay-b,coin:S.coin});S.hist=S.hist.slice(0,12);
  $('#hist').innerHTML=S.hist.map(h=>`<tr><td>${h.game}</td><td>${h.res}</td><td>${h.mult.toFixed(2)}×</td><td class="p ${h.profit>=0?'pos':'neg'}">${h.profit>=0?'+':''}${h.profit.toFixed(COINS[h.coin].d)} ${h.coin}</td></tr>`).join('')}

/* Dice */
const diceChance=()=>{const t=+$('#dt').value;return S.over?100-t:t};
function calc(){
  if(S.game==='dice'){const t=+$('#dt').value,ch=diceChance(),m=99/ch;$('#dtv').textContent=t;
    $('#track').style.background=S.over?`linear-gradient(90deg,var(--lose) ${t}%,var(--win) ${t}%)`:`linear-gradient(90deg,var(--win) ${t}%,var(--lose) ${t}%)`;
    stats(m,ch)}
  else if(S.game==='limbo'){const t=Math.max(1.01,+$('#lt').value||2);stats(t,99/t)}
  else if(S.game==='mines'){if(!M.on){const m=+$('#mc').value||3;stats(1,(25-m)/25*100)}}else if(S.game==='coin')stats(1.98,50);else if(S.game==='keno')kenoInfo();else dash()
}
function stats(m,ch){const b=bet()||0;$('#st-m').textContent=m.toFixed(2)+'×';$('#st-c').textContent=ch.toFixed(2)+'%';$('#st-w').textContent=fmt(b*m)}
async function playDice(){const b=bet();if(!take(b))return;
  const f=(await floats(0))[0],roll=Math.floor(f*10000)/100,t=+$('#dt').value;
  const win=S.over?roll>t:roll<t,m=99/diceChance(),el=$('#roll');
  el.textContent=roll.toFixed(2);el.className='big '+(win?'win':'lose');$('#mark').style.left=roll+'%';
  settle('Dice',b,win?b*m:0,win?m:0,roll.toFixed(2));msg(win?`Wygrana ${fmt(b*m)} ${S.coin}`:'Przegrana','');}

/* Limbo */
async function playLimbo(){const b=bet(),t=Math.max(1.01,+$('#lt').value||2);if(!take(b))return;
  const f=(await floats(0))[0];let r=Math.floor(99/(1-f))/100;if(r<1)r=1;r=Math.min(r,1e6);
  const win=r>=t,el=$('#lres');el.textContent=r.toFixed(2)+'×';el.className='big '+(win?'win':'lose');
  settle('Limbo',b,win?b*t:0,win?t:0,r.toFixed(2)+'×');msg(win?`Wygrana ${fmt(b*t)} ${S.coin}`:'Przegrana','')}

/* Mines */
function minesMult(k,m){let x=0.99;for(let i=0;i<k;i++)x*=(25-i)/(25-m-i);return x}
function drawGrid(reveal){const g=$('#grid');g.innerHTML='';
  for(let i=0;i<25;i++){const t=document.createElement('button');t.className='tile';t.setAttribute('aria-label','Pole '+(i+1));
    const opened=M.open.includes(i),mine=M.mines.includes(i);
    if(opened){t.classList.add('gem');t.textContent='◆';t.disabled=true}
    else if(reveal){t.disabled=true;if(mine){t.classList.add('bomb');t.textContent='✸'}else{t.classList.add('ghost');t.textContent='◆'}}
    else if(!M.on)t.disabled=true;
    t.onclick=()=>pick(i);g.appendChild(t)}}
async function startMines(){const m=Math.min(24,Math.max(1,Math.floor(+$('#mc').value||3))),b=bet();if(!take(b))return;
  const f=[...await floats(0),...await floats(1),...await floats(2)],a=[...Array(25).keys()];
  for(let i=24;i>0;i--){const j=Math.floor(f[24-i]*(i+1));[a[i],a[j]]=[a[j],a[i]]}
  Object.assign(M,{on:true,bet:b,m,mines:a.slice(0,m),open:[],mult:1});
  $('#go').classList.add('hide');$('#cash').classList.remove('hide');$('#cash').disabled=true;$('#mc').disabled=true;$('#bet').disabled=true;
  msg('Odkrywaj pola i unikaj min.');mineInfo();drawGrid()}
function mineInfo(){const k=M.open.length;M.mult=minesMult(k,M.m);const nx=minesMult(k+1,M.m);
  stats(M.mult,(25-M.m-k)/(25-k)*100);$('#nextm').textContent=`Następne pole: ${nx.toFixed(2)}×`;$('#cash').textContent=`Wypłać ${fmt(M.bet*M.mult)} ${S.coin}`;$('#cash').disabled=k===0}
function endMines(){M.on=false;$('#go').classList.remove('hide');$('#cash').classList.add('hide');$('#mc').disabled=false;$('#bet').disabled=false;$('#nextm').textContent=''}
function pick(i){if(!M.on||M.open.includes(i))return;
  if(M.mines.includes(i)){M.open.push(-1);M.open.pop();endMines();drawGrid(true);settle('Mines',M.bet,0,0,`${M.m} min, trafiona`);msg('Mina! Przegrana.','var(--lose)');return}
  M.open.push(i);snd('hit');mineInfo();
  if(M.open.length===25-M.m)cashMines();else drawGrid()}
function cashMines(){if(!M.on||!M.open.length)return;const pay=M.bet*M.mult,mu=M.mult;endMines();drawGrid(true);
  settle('Mines',M.bet,pay,mu,`${M.open.length} pól`);msg(`Wypłacono ${fmt(pay)} ${S.coin}`,'var(--win)')}

const dash=()=>{$('#st-m').textContent=$('#st-c').textContent=$('#st-w').textContent='–'};
const sleep=ms=>new Promise(r=>setTimeout(r,ms)),still=()=>matchMedia('(prefers-reduced-motion:reduce)').matches;

/* Coinflip */
let coinPick=0;
async function playCoin(){const b=bet();if(!take(b))return;const r=(await floats(0))[0]<.5?0:1,win=r===coinPick,el=$('#cres');
  el.textContent=r?'Reszka':'Orzeł';el.className='big '+(win?'win':'lose');
  settle('Coinflip',b,win?b*1.98:0,win?1.98:0,el.textContent);msg(win?`Wygrana ${fmt(b*1.98)} ${S.coin}`:'Przegrana','')}

/* Plinko */
const PR=12,PM=[[10,3,1.6,1.4,1.1,1,.5,1,1.1,1.4,1.6,3,10],[33,11,4,2,1.1,.6,.3,.6,1.1,2,4,11,33],[170,24,8.1,2,.7,.2,.2,.2,.7,2,8.1,24,170]];let risk=1,pk=null;
function drawPlinko(ball){const x=$('#pc').getContext('2d'),W=400,H=330,cs=getComputedStyle(document.documentElement),g=n=>cs.getPropertyValue(n),dx=W/14;
  x.clearRect(0,0,W,H);x.fillStyle=g('--mute');
  for(let r=0;r<PR;r++)for(let k=0;k<=r+2;k++){x.beginPath();x.arc(W/2+(k-(r+2)/2)*dx,24+r*22,3,0,7);x.fill()}
  x.font='600 10px sans-serif';x.textAlign='center';
  PM[risk].forEach((m,i)=>{x.fillStyle=pk===i?g(m>=1?'--win':'--lose'):g('--mute');x.fillText(m+'×',W/2+(i-6)*dx,H-8)});
  if(ball){x.fillStyle=g('--gold');x.beginPath();x.arc(ball[0],ball[1],7,0,7);x.fill()}}
async function playPlinko(){const b=bet();if(!take(b))return;const f=[...await floats(0),...await floats(1)],dx=400/14,P=[[200,6]];let k=0;pk=null;
  for(let r=0;r<PR;r++){k+=f[r]>=.5;P.push([200+(2*k-r-1)*dx/2,46+r*22])}
  if(!still())for(let i=1;i<P.length;i++){const a=P[i-1],c=P[i];snd('tick');await new Promise(res=>{const t0=performance.now();(function s(t){const u=Math.min(1,(t-t0)/90);drawPlinko([a[0]+(c[0]-a[0])*u,a[1]+(c[1]-a[1])*u]);u<1?requestAnimationFrame(s):res()})(t0)})}
  pk=k;drawPlinko();const m=PM[risk][k];settle('Plinko',b,b*m,m,m+'×');msg(m>=1?`Wygrana ${fmt(b*m)} ${S.coin}`:`Zwrot ${fmt(b*m)} ${S.coin}`,'')}

/* Keno */
let kp=[];
const C=(n,k)=>{let r=1;for(let i=1;i<=k;i++)r=r*(n-k+i)/i;return r};
function kenoTab(n){if(!n)return[];const t=Math.ceil(n/2.5),mx=Math.min(n,10),p=h=>C(n,h)*C(40-n,10-h)/C(40,10);let s=0;for(let h=t;h<=mx;h++)s+=Math.pow(p(h),.4);const c=.99/s,o=[];for(let h=t;h<=mx;h++)o[h]=c/Math.pow(p(h),.6);return o}
function drawKeno(dr){const g=$('#kg');g.innerHTML='';for(let i=1;i<=40;i++){const b=document.createElement('button'),p=kp.includes(i),d=dr&&dr.includes(i);b.className='kn'+(d&&p?' hit':d?' miss':p?' sel':'');b.textContent=i;b.onclick=()=>{if(S.busy)return;kp=p?kp.filter(x=>x!==i):kp.length<10?[...kp,i]:kp;drawKeno();kenoInfo()};g.appendChild(b)}}
function kenoInfo(){const e=kenoTab(kp.length).map((m,h)=>m?`${h}: ${m<10?m.toFixed(2):Math.round(m)}×`:'').filter(Boolean).join(' · ');$('#kinfo').textContent=kp.length?`Trafienia i mnożniki: ${e}`:'Wybierz od 1 do 10 liczb.';dash()}
async function playKeno(){if(!kp.length){msg('Wybierz liczby.','var(--lose)');return}const b=bet();if(!take(b))return;
  const f=[...await floats(0),...await floats(1)],a=[...Array(40).keys()].map(x=>x+1);
  for(let i=0;i<10;i++){const j=i+Math.floor(f[i]*(40-i));[a[i],a[j]]=[a[j],a[i]]}
  const dr=a.slice(0,10),h=kp.filter(x=>dr.includes(x)).length,m=kenoTab(kp.length)[h]||0;drawKeno();let k=0;for(const d of dr){const hit=kp.includes(d);k+=hit;$('#kg').children[d-1].className='kn '+(hit?'hit':'miss');snd(hit?'hit':'tick');msg(`Trafienia: ${k}`,'');if(!still())await sleep(150)}
  settle('Keno',b,b*m,m,`${h}/${kp.length}`);msg(m?`Trafiono ${h}, wygrana ${fmt(b*m)} ${S.coin}`:`Trafiono ${h}, bez wygranej`,'')}

/* Blackjack */
const B={deck:[],i:0,p:[],d:[],bet:0},rk='A23456789TJQK',su='♠♥♦♣';
const cval=n=>{const r=n%13;return r===0?11:r>=9?10:r+1};
function tot(h){let t=0,a=0;for(const n of h){t+=cval(n);if(n%13===0)a++}while(t>21&&a--)t-=10;return t}
const hand=(h,hide)=>h.map((n,i)=>hide&&i===1?'<div class="cardc back">?</div>':`<div class="cardc${[1,2].includes(n/13|0)?' r':''}">${rk[n%13]==='T'?'10':rk[n%13]}${su[n/13|0]}</div>`).join('');
function renderBj(hide){$('#bjd').innerHTML=hand(B.d,hide);$('#bjp').innerHTML=hand(B.p);$('#bjdt').textContent=tot(hide?[B.d[0]]:B.d);$('#bjpt').textContent=tot(B.p)}
async function startBj(){const b=bet();if(!take(b))return;const f=[];for(let r=0;r<7;r++)f.push(...await floats(r));
  const a=[...Array(52).keys()];for(let i=51;i>0;i--){const j=Math.floor(f[51-i]*(i+1));[a[i],a[j]]=[a[j],a[i]]}
  Object.assign(B,{deck:a,i:4,p:[a[0],a[2]],d:[a[1],a[3]],bet:b});snd('card');M.on=true;$('#go').classList.add('hide');$('#bet').disabled=true;
  if(tot(B.p)===21||tot(B.d)===21){endBj();return}
  $('#bjact').classList.remove('hide');$('#bdbl').disabled=S.bal[S.coin]<b-1e-12;renderBj(true);msg('Dobierasz, stoisz czy podwajasz?')}
function endBj(){const pt=tot(B.p),pbj=B.p.length===2&&pt===21;if(pt<=21&&!pbj)while(tot(B.d)<17)B.d.push(B.deck[B.i++]);
  const dt=tot(B.d),dbj=B.d.length===2&&dt===21;renderBj(false);let m=0,t;
  if(pt>21)t='Przegrana: powyżej 21';else if(pbj&&!dbj){m=2.5;t='Blackjack! Wypłata 3:2'}else if(dbj&&!pbj)t='Krupier ma blackjacka';else if(dt>21||pt>dt){m=2;t='Wygrana'}else if(pt===dt){m=1;t='Remis, zwrot stawki'}else t='Przegrana';
  M.on=false;$('#bjact').classList.add('hide');$('#go').classList.remove('hide');$('#bet').disabled=false;
  settle('Blackjack',B.bet,B.bet*m,m,`${pt} vs ${dt}`);msg(t,m>1?'var(--win)':m<1?'var(--lose)':'')}
$('#bhit').onclick=()=>{snd('card');B.p.push(B.deck[B.i++]);$('#bdbl').disabled=true;renderBj(true);if(tot(B.p)>=21)endBj()};
$('#bstd').onclick=endBj;
$('#bdbl').onclick=()=>{snd('card');S.bal[S.coin]-=B.bet;B.bet*=2;upd();B.p.push(B.deck[B.i++]);endBj()};

/* Slot */
const SY=['🍒','🍋','🍇','🔔','💎','7️⃣','⭐'],SW=[30,26,22,16,10,6,5],SP=[[6,18,60],[6,24,72],[12,30,90],[18,48,150],[30,90,300],[60,180,1200]],
  LN=[[1,1,1,1,1],[0,0,0,0,0],[2,2,2,2,2],[0,1,2,1,0],[2,1,0,1,2],[0,0,1,2,2],[2,2,1,0,0],[1,0,0,0,1],[1,2,2,2,1],[0,1,0,1,0]];
const sym=f=>{let x=f*SW.reduce((a,b)=>a+b),i=0;while(x>=SW[i])x-=SW[i++];return i};
function drawSlot(g,win){const c=$('#reels').children;g.forEach((s,i)=>{c[i].textContent=SY[s];c[i].classList.toggle('w',!!win&&win.has(i))})}
async function spinSlot(tag){const f=[...await floats(tag+'a'),...await floats(tag+'b')],g=f.slice(0,15).map(sym),c=$('#reels').children;
  for(const e of c)e.classList.remove('w');
  if(!still())await Promise.all([0,1,2,3,4].map(col=>new Promise(res=>{let n=0;const t=setInterval(()=>{for(let r=0;r<3;r++)c[r*5+col].textContent=SY[Math.random()*7|0];if(++n>6+col*4){clearInterval(t);res()}},70)})));
  return g}
function evalSlot(g,lb){let pay=0;const w=new Set();for(const L of LN){const s=g[L[0]*5];if(s===6)continue;let n=1;while(n<5&&g[L[n]*5+n]===s)n++;if(n>=3){pay+=SP[s][n-3]*lb;for(let k=0;k<n;k++)w.add(L[k]*5+k)}}return[pay,w,g.filter(x=>x===6).length]}
async function playSlot(){const b=bet();if(!take(b))return;const lb=b/10;let sum=0,n=0,fs=0,g=await spinSlot('s0'),r=evalSlot(g,lb);sum+=r[0];drawSlot(g,r[1]);
  if(r[2]>=3){fs=10;msg('⭐ Bonus: 10 darmowych spinów, wygrane ×2','var(--gold)');await sleep(1300)}
  while(fs>0&&n<50){fs--;n++;msg(`Darmowy spin ${n}, zostało ${fs}`,'var(--gold)');g=await spinSlot('f'+n);r=evalSlot(g,lb);sum+=r[0]*2;drawSlot(g,r[1]);
    if(r[2]>=3){fs+=10;msg('⭐ Dodatkowe 10 spinów','var(--gold)');await sleep(1000)}else await sleep(r[0]?800:400)}
  $('#st-w').textContent=fmt(sum);settle('Slot',b,sum,sum/b,n?`${n} darmowych`:sum?'wygrana':'–');
  msg(sum?`Wygrana ${fmt(sum)} ${S.coin}${n?` (z darmowymi spinami: ${n})`:''}`:'Brak wygranej','')}

document.querySelectorAll('[data-c]').forEach(b=>b.onclick=()=>{coinPick=+b.dataset.c;document.querySelectorAll('[data-c]').forEach(x=>x.classList.toggle('on',x===b))});
document.querySelectorAll('[data-r]').forEach(b=>b.onclick=()=>{risk=+b.dataset.r;document.querySelectorAll('[data-r]').forEach(x=>x.classList.toggle('on',x===b));drawPlinko()});
$('#kclr').onclick=()=>{if(!S.busy){kp=[];drawKeno();kenoInfo()}};
$('#krnd').onclick=()=>{if(S.busy)return;kp=[];while(kp.length<5){const x=1+Math.random()*40|0;if(!kp.includes(x))kp.push(x)}drawKeno();kenoInfo()};

/* Dźwięk */
let AC=null,snOn=true;
const SN={click:[[520,.04,'square',.04]],tick:[[880,.03,'triangle',.06]],hit:[[660,.06,'sine',.12],[990,.1,'sine',.12]],card:[[300,.05,'triangle',.1]],spin:[[240,.03,'square',.025]],stop:[[150,.09,'triangle',.18]],win:[[523,.09],[659,.09],[784,.16]],big:[[523,.08],[659,.08],[784,.08],[1047,.1],[1319,.1],[1568,.3]],lose:[[220,.14,'sawtooth',.06],[165,.26,'sawtooth',.06]]};
function snd(t){if(!snOn||!SN[t])return;try{AC=AC||new(window.AudioContext||window.webkitAudioContext)();if(AC.state==='suspended')AC.resume();let at=AC.currentTime;for(const[f,d,w,v]of SN[t]){const o=AC.createOscillator(),g=AC.createGain();o.type=w||'sine';o.frequency.value=f;g.gain.setValueAtTime(v||.1,at);g.gain.exponentialRampToValueAtTime(.0001,at+d);o.connect(g);g.connect(AC.destination);o.start(at);o.stop(at+d);at+=d*.85}}catch(e){}}
$('#snd').onclick=()=>{snOn=!snOn;$('#snd').textContent=snOn?'🔊':'🔇';snd('click')};

/* Faucet: 0.20 SC co minutę */
let fcT=0;
function faucetTick(){const l=Math.ceil((fcT-Date.now())/1000),b=$('#fc');b.disabled=l>0;b.textContent=l>0?`Faucet za ${l} s`:'Faucet: odbierz 0.20 SC'}
$('#fc').onclick=()=>{if(Date.now()<fcT)return;S.bal.SC+=0.2;fcT=Date.now()+60000;upd();faucetTick();snd('win');msg('Faucet: +0.20 SC','var(--win)')};
setInterval(faucetTick,500);

/* Keno: mnożnik maks. 1000× przy 10 liczbach (10·n² dla n typów), zwrot 99% */
function kenoTab(n){if(!n)return[];const t=Math.ceil(n/2.5),mx=Math.min(n,10),cap=10*n*n,p=h=>C(n,h)*C(40-n,10-h)/C(40,10),
  mk=a=>{let s=0;for(let h=t;h<=mx;h++)s+=Math.pow(p(h),1-a);const c=.99/s,o=[];for(let h=t;h<=mx;h++)o[h]=c/Math.pow(p(h),a);return o};
  let o=mk(.6);if(o[mx]<=cap)return o;let lo=0,hi=.6;for(let i=0;i<40;i++){const a=(lo+hi)/2;if(mk(a)[mx]>cap)hi=a;else lo=a}o=mk(lo);o[mx]=cap;return o}

/* Slot: bębny przewijane płynnie, kolejne zatrzymania, podświetlenie wygranych */
function drawSlot(g,win){document.querySelectorAll('#reels .reel').forEach((rl,c)=>{rl.innerHTML=`<div class="strip">${[0,1,2].map(r=>`<div class="sy${win&&win.has(r*5+c)?' w':''}">${SY[g[r*5+c]]}</div>`).join('')}</div>`})}
async function spinSlot(tag){const f=[...await floats(tag+'a'),...await floats(tag+'b')],g=f.slice(0,15).map(sym),rs=[...document.querySelectorAll('#reels .reel')];
  if(still()){drawSlot(g);snd('stop');return g}
  const tk=setInterval(()=>snd('spin'),90),sy=s=>`<div class="sy">${SY[s]}</div>`;
  await Promise.all(rs.map((rl,c)=>new Promise(res=>{const st=rl.firstChild,cur=[...st.children].map(e=>e.outerHTML.replace(' w','')),K=12+c*6,
    mid=Array.from({length:K},()=>sy(Math.random()*7|0)),fin=[0,1,2].map(r=>sy(g[r*5+c])),d=1+c*.32;
    st.innerHTML=[...cur,...mid,...fin].join('');const N=st.children.length;st.style.transition='none';st.style.transform='none';void st.offsetHeight;
    st.style.filter='blur(1.2px)';st.style.transition=`transform ${d}s cubic-bezier(.2,.75,.25,1)`;st.style.transform=`translateY(-${(N-3)/N*100}%)`;
    setTimeout(()=>{st.style.filter='';snd('stop');res()},d*1000)})));
  clearInterval(tk);return g}

/* Zapis w przeglądarce */
function save(){try{localStorage.setItem('hh7',JSON.stringify({bal:S.bal,coin:S.coin,fcT,server:S.server,client:S.client,nonce:S.nonce,view:VIEW}))}catch(e){}}

/* Widok: komputer / telefon */
let VIEW='desktop';
function setView(v){VIEW=v;document.documentElement.dataset.view=v;document.querySelectorAll('[data-v]').forEach(b=>b.classList.toggle('on',b.dataset.v===v));
  document.querySelector('meta[name=viewport]').content=v==='desktop'?'width=1100, viewport-fit=cover':'width=device-width, initial-scale=1, viewport-fit=cover';save()}
document.querySelectorAll('[data-v]').forEach(b=>b.onclick=()=>setView(b.dataset.v));

/* Keno: 3 poziomy ryzyka (t = próg opłacanych trafień, a = kształt krzywej, k = limit mnożnika k·n²; 10 liczb: 300× / 600× / 1000×), zwrot 99% */
const KR=[{t:3,a:.45,k:3},{t:2.5,a:.6,k:6},{t:1.8,a:.75,k:10}];let kr=1;
function kenoTab(n,r=kr){if(!n)return[];const R=KR[r],t=Math.ceil(n/R.t),mx=Math.min(n,10),cap=R.k*n*n,p=h=>C(n,h)*C(40-n,10-h)/C(40,10),
  mk=a=>{let s=0;for(let h=t;h<=mx;h++)s+=Math.pow(p(h),1-a);const c=.99/s,o=[];for(let h=t;h<=mx;h++)o[h]=c/Math.pow(p(h),a);return o};
  let o=mk(R.a);if(o[mx]<=cap||t>=mx)return o;let lo=0,hi=R.a;for(let i=0;i<40;i++){const a=(lo+hi)/2;if(mk(a)[mx]>cap)hi=a;else lo=a}o=mk(lo);o[mx]=cap;return o}
document.querySelectorAll('[data-k]').forEach(b=>b.onclick=()=>{if(S.busy)return;kr=+b.dataset.k;document.querySelectorAll('[data-k]').forEach(x=>x.classList.toggle('on',x===b));kenoInfo()});
document.querySelectorAll('[data-go]').forEach(b=>b.onclick=()=>{show(b.dataset.go);scrollTo(0,0)});

/* UI */
function show(g){if(M.on||S.busy)return;document.documentElement.dataset.page=g==='home'?'home':'game';document.querySelectorAll('#tabs button').forEach(b=>b.classList.toggle('on',b.dataset.g===g));if(g==='home')return;S.game=g;
  document.querySelectorAll('#tabs button').forEach(b=>b.classList.toggle('on',b.dataset.g===g));
  for(const k of['dice','mines','limbo','coin','plinko','bj','keno','slot']){$('#c-'+k).classList.toggle('hide',k!==g);$('#s-'+k).classList.toggle('hide',k!==g)}
  $('#nextm').textContent='';msg('Ustaw stawkę i zacznij.');if(g==='mines')drawGrid();if(g==='plinko')drawPlinko();if(g==='keno')drawKeno();calc()}
document.querySelectorAll('#tabs button').forEach(b=>b.onclick=()=>show(b.dataset.g));
document.querySelectorAll('[data-o]').forEach(b=>b.onclick=()=>{S.over=b.dataset.o==='1';
  document.querySelectorAll('[data-o]').forEach(x=>x.classList.toggle('on',x===b));calc()});
$('#go').onclick=async()=>{if(S.busy)return;S.busy=true;try{await({dice:playDice,limbo:playLimbo,mines:startMines,coin:playCoin,plinko:playPlinko,bj:startBj,keno:playKeno,slot:playSlot})[S.game]()}finally{S.busy=false}};
$('#cash').onclick=cashMines;
$('#half').onclick=()=>{$('#bet').value=Math.max(COINS[S.coin].step/10,bet()/2).toFixed(COINS[S.coin].d);calc()};
$('#dbl').onclick=()=>{$('#bet').value=(bet()*2).toFixed(COINS[S.coin].d);calc()};
['bet','dt','lt','mc'].forEach(id=>$('#'+id).addEventListener('input',calc));
$('#coin').onchange=e=>{if(M.on){e.target.value=S.coin;return}setCoin(e.target.value)};
$('#reset').onclick=()=>{if(M.on)return;S.bal.GC=10000;upd();msg('Przywrócono 10 000 GC.')};
$('#cs').onchange=e=>{if(M.on){e.target.value=S.client;return}S.client=e.target.value.trim()||S.client;upd()};
$('#rot').onclick=async()=>{if(M.on)return;$('#ps').textContent=S.server;S.server=rand();S.hash=await sha(S.server);S.nonce=0;upd()};
(async()=>{S.hash=await sha(S.server);$('#reels').innerHTML='<div class="reel"></div>'.repeat(5);drawSlot(Array.from({length:15},()=>Math.random()*6|0));let sv=null;try{sv=JSON.parse(localStorage.getItem('hh7'))}catch(e){}
if(sv){if(sv.bal)Object.assign(S.bal,sv.bal);['GC','SC'].forEach(k=>{if(!isFinite(S.bal[k]))S.bal[k]=k==='GC'?10000:1});if(sv.server){S.server=sv.server;S.hash=await sha(S.server)}if(sv.client)S.client=sv.client;S.nonce=sv.nonce|0;fcT=+sv.fcT||0;if(COINS[sv.coin])S.coin=sv.coin}
$('#coin').value=S.coin;setView(sv&&sv.view||(matchMedia('(max-width:760px)').matches?'mobile':'desktop'));setCoin(S.coin);faucetTick();drawGrid();drawKeno();drawPlinko();calc();show('home')})();
</script>
</body>
</html>
