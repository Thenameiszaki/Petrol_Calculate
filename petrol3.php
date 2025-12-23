<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Petrol Control System</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    height:100vh;
    font-family:'Orbitron',sans-serif;
    background:radial-gradient(circle at top,#0f766e,#020617);
    overflow:hidden;
    color:#e5e7eb;
}

/* Background grid animation */
.bg{
    position:fixed;
    inset:0;
    background:
      linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
    background-size:40px 40px;
    animation:scroll 30s linear infinite;
}
@keyframes scroll{
    from{background-position:0 0}
    to{background-position:400px 400px}
}

.system{
    position:relative;
    z-index:2;
    height:100%;
    display:flex;
    justify-content:center;
    align-items:center;
}

.panel{
    width:1000px;
    max-width:95%;
    background:rgba(0,0,0,.65);
    border-radius:30px;
    padding:40px;
    box-shadow:0 40px 100px rgba(0,0,0,.9);
}

/* Header */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.header h1{
    color:#22d3ee;
    letter-spacing:2px;
}
.status{
    padding:10px 20px;
    background:#22d3ee;
    color:#000;
    border-radius:30px;
    font-size:12px;
    font-weight:bold;
}

/* Grid */
.grid{
    margin-top:40px;
    display:grid;
    grid-template-columns:1.2fr 1fr;
    gap:40px;
}

/* Control blocks */
.control{
    background:rgba(255,255,255,.05);
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
}
.control-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}
.control-header span{
    font-size:14px;
    color:#22d3ee;
}
.control input[type=range]{
    width:100%;
    accent-color:#22d3ee;
}
.control input[type=number]{
    width:120px;
    background:#000;
    border:none;
    border-radius:10px;
    padding:8px;
    color:#22d3ee;
    text-align:right;
}

/* Fuel tank */
.tank-wrap{
    display:flex;
    justify-content:center;
}
.tank{
    height:320px;
    width:140px;
    border:4px solid #22d3ee;
    border-radius:25px;
    position:relative;
    overflow:hidden;
}
.fuel{
    position:absolute;
    bottom:0;
    width:100%;
    height:0%;
    background:linear-gradient(#22d3ee,#0284c7);
    transition:height .6s ease;
}
.tank .value{
    position:absolute;
    inset:0;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:20px;
}

/* Results */
.results{
    margin-top:40px;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}
.card{
    background:rgba(255,255,255,.08);
    padding:25px;
    border-radius:20px;
    text-align:center;
}
.card h3{
    font-size:12px;
    opacity:.6;
}
.card div{
    font-size:26px;
    color:#22d3ee;
}

/* Responsive */
@media(max-width:900px){
    .grid{grid-template-columns:1fr}
    .results{grid-template-columns:1fr}
}
</style>
</head>

<body>
<div class="bg"></div>

<div class="system">
<div class="panel">

<div class="header">
    <h1>PETROL CONTROL SYSTEM</h1>
    <div class="status">ONLINE</div>
</div>

<div class="grid">

<!-- LEFT CONTROLS -->
<div>

    <div class="control">
        <div class="control-header">
            <strong>Fuel Budget</strong>
            <span id="amountLabel">RM 50.00</span>
        </div>
        <input type="range" min="10" max="200" step="1" value="50" id="amountRange">
    </div>

    <div class="control">
        <div class="control-header">
            <strong>Price Per Liter</strong>
            <span id="priceLabel">RM 2.05 / L</span>
        </div>
        <input type="range" min="1.80" max="3.00" step="0.01" value="2.05" id="priceRange">
    </div>

</div>

<!-- RIGHT VISUAL -->
<div class="tank-wrap">
    <div class="tank">
        <div class="fuel" id="fuel"></div>
        <div class="value" id="literLabel">0.000 L</div>
    </div>
</div>

</div>

<div class="results">
    <div class="card">
        <h3>ACTUAL COST</h3>
        <div id="actual">RM 0.00</div>
    </div>
    <div class="card">
        <h3>SUBSIDISED COST</h3>
        <div id="subsidi">RM 0.00</div>
    </div>
    <div class="card">
        <h3>FUEL LEVEL</h3>
        <div id="eff">0%</div>
    </div>
</div>

</div>
</div>

<script>
const amount=document.getElementById('amountRange');
const price=document.getElementById('priceRange');
const fuel=document.getElementById('fuel');

const amountLabel=document.getElementById('amountLabel');
const priceLabel=document.getElementById('priceLabel');
const literLabel=document.getElementById('literLabel');
const actual=document.getElementById('actual');
const subsidi=document.getElementById('subsidi');
const eff=document.getElementById('eff');

function update(){
    let a=parseFloat(amount.value);
    let p=parseFloat(price.value);
    let liter=a/p;
    let sub=1.99;

    amountLabel.innerText="RM "+a.toFixed(2);
    priceLabel.innerText="RM "+p.toFixed(2)+" / L";
    literLabel.innerText=liter.toFixed(3)+" L";

    actual.innerText="RM "+a.toFixed(2);
    subsidi.innerText="RM "+(liter*sub).toFixed(2);

    let percent=Math.min((liter/80)*100,100);
    fuel.style.height=percent+"%";
    eff.innerText=percent.toFixed(1)+"%";
}

amount.oninput=price.oninput=update;
update();
</script>

</body>
</html>
