<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Santa’s Gift Catch – GCB Brands</title>
<style>
  :root{--bg:#0b1030;--panel:rgba(9,13,42,.86);--txt:#fff;--mut:#b9c2ee;--red:#e63946;--gold:#ffd166;
    box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
  html{scroll-padding-top:env(safe-area-inset-top,0px)}
  *{box-sizing:border-box}
  html,body{margin:0;min-height:100%}
  body{background:radial-gradient(ellipse at 50% 0,#1d2a66,#0b1030 70%);background-color:var(--bg);color:var(--txt);
    font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;display:flex;flex-direction:column;align-items:center;
    justify-content:center;gap:10px;padding:10px;min-height:100vh}
  #logo{height:clamp(34px,6vh,52px);max-width:55vw;object-fit:contain}
  #wrap{position:relative;width:min(100%,440px,calc((100vh - 110px)*.6667));aspect-ratio:2/3;border-radius:18px;overflow:hidden;
    box-shadow:0 18px 50px rgba(0,0,0,.55),0 0 0 2px rgba(255,255,255,.08)}
  @supports (height:100dvh){#wrap{width:min(100%,440px,calc((100dvh - 110px)*.6667))}body{min-height:100dvh}}
  canvas{display:block;width:100%;height:100%;touch-action:none;cursor:ew-resize}
  .panel{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;gap:9px;
    padding:18px 22px;text-align:center;background:var(--panel);overflow:auto;animation:in .5s ease}
  .panel::before,.panel::after{content:"";margin:auto}
  .panel[hidden]{display:none}
  @keyframes in{from{opacity:0;transform:scale(.97)}to{opacity:1;transform:none}}
  h2{margin:0;font-size:clamp(22px,6vw,30px);line-height:1.15}
  .lead{margin:0;color:var(--mut);font-size:15px}
  label{font-size:13px;color:var(--mut)}
  input{width:100%;max-width:260px;padding:11px 14px;border-radius:12px;border:2px solid #3a4590;background:#121945;color:#fff;font-size:17px;text-align:center}
  input:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
  .how{list-style:none;margin:2px 0;padding:0;font-size:14px;line-height:1.7;color:#dfe4ff}
  .sm{margin:0;font-size:12.5px;color:var(--mut)}
  .btn{font:700 17px system-ui,sans-serif;padding:12px 30px;border-radius:99px;border:0;background:var(--red);color:#fff;cursor:pointer;
    box-shadow:0 6px 0 #9b1d29;transition:transform .08s,box-shadow .08s}
  .btn:active{transform:translateY(4px);box-shadow:0 2px 0 #9b1d29}
  .btn.alt{background:#2b3a8f;box-shadow:0 6px 0 #1b2766}
  .btn.sm2{font-size:15px;padding:10px 22px}
  .btn:disabled{opacity:.6;cursor:default}
  .btn:focus-visible{outline:3px solid var(--gold);outline-offset:3px}
  .big{font-size:clamp(54px,16vw,78px);font-weight:800;color:var(--gold);line-height:1;text-shadow:0 4px 0 rgba(0,0,0,.35)}
  .row{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-top:4px}
  .snd{position:absolute;top:44px;right:8px;z-index:3;width:38px;height:38px;border-radius:50%;border:0;background:rgba(255,255,255,.16);color:#fff;font-size:18px;cursor:pointer}
  .snd:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
  .tree{font-size:56px;line-height:1;animation:bob 1.6s ease-in-out infinite}
  @keyframes bob{50%{transform:translateY(-8px) scale(1.06)}}
  .cd{font-size:44px;font-weight:800;color:var(--gold);min-height:52px;display:flex;align-items:center;justify-content:center}
  .cd.talk{animation:bob 1.2s ease-in-out infinite}
  #start{cursor:pointer}
  .plogo{display:block;height:clamp(90px,17vh,130px);max-width:88%;object-fit:contain}
  .plogo.s{height:clamp(64px,12vh,96px)}
  .plogo[hidden]{display:none}
  .brand{color:var(--gold);font-weight:700}
  .top10{width:100%;max-width:300px;display:flex;flex-direction:column;align-items:center;gap:7px;padding:12px;border-radius:16px;
    background:rgba(255,209,102,.12);border:2px solid rgba(255,209,102,.7)}
  .top10[hidden]{display:none}
  .top10 b{color:var(--gold);font-size:16px}
  .top10 .ok{color:#7be495;font-size:14px;font-weight:700}
  .panel{scrollbar-width:none}.panel::-webkit-scrollbar{display:none}
  #end{gap:6px;padding:12px 18px}
  #end .plogo.s{height:clamp(44px,8vh,64px)}
  #end .big{font-size:clamp(44px,12vw,60px)}
  #end.has10 .plogo,#end.has10 .byline{display:none}
  #end .row{gap:8px;margin-top:2px}
  #end .row .btn{padding:10px 18px;font-size:15px;box-shadow:0 4px 0 #9b1d29}
  #end .row .btn.alt{box-shadow:0 4px 0 #1b2766}
  .top10{padding:10px;gap:6px}
  .top10 .sm:empty{display:none}
  @media (prefers-reduced-motion:reduce){.panel,.tree,.cd.talk{animation:none}}
</style>
</head>
<body>

<div id="wrap">
  <canvas id="c" aria-label="Santa’s Gift Catch game"></canvas>
  <button class="snd" id="snd" type="button" aria-label="Sound on or off">🔊</button>

  <div class="panel" id="ask">
    <img class="plogo" alt="" hidden>
    <h2>Merry Christmas! 🎄</h2>
    <p class="lead"><span class="brand brandName"></span> wishes you a joyful Christmas.<br>Type your name to start.</p>
    <input id="nm" maxlength="20" autocomplete="given-name" placeholder="Type your name" aria-label="Your name">
    <button class="btn" id="go" type="button">Start 🎅</button>
    <p class="sm">🔊 Turn on your phone sound</p>
  </div>

  <div class="panel" id="start" hidden>
    <img class="plogo s" alt="" hidden>
    <h2 id="wish">Merry Christmas!</h2>
    <p class="lead"><span class="brand brandName"></span> wishes you joy, love and lots of gifts.<br>Santa flies by with his reindeer and drops gifts. You catch them!</p>
    <ul class="how">
      <li>🎁 Gift = +1 &nbsp;(catch many in a row for bonus)</li>
      <li>⭐ Star = +5 and +2 seconds</li>
      <li>🚫 Red ban sign = lose a heart ♥</li>
      <li>🦘 Jump to catch gifts higher up: +1 extra in the air</li>
    </ul>
    <p class="sm">Slide to run. Tap or swipe up to jump.<br>Keys: ← → run, ↑ or Space jump. You get 30 seconds.</p>
    <div class="cd" id="cd" aria-live="polite">🎅</div>
    <p class="sm" id="hint">Get ready…</p>
  </div>

  <div class="panel" id="end" hidden>
    <img class="plogo s" alt="" hidden>
    <h2 id="eh"></h2>
    <div class="big" id="es">0</div>
    <p class="lead" id="eb"></p>
    <p class="sm" id="em"></p>
    <p class="sm" id="tp"></p>

    <div class="top10" id="t10" hidden>
      <b id="t10h">🎉 You may be in the Top 10!</b>
      <p class="sm" id="t10s">We will contact you. Please give your mobile number.</p>
      <input id="ph" type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="10" autocomplete="tel" placeholder="10-digit mobile number" aria-label="Mobile number">
      <button class="btn sm2" id="phgo" type="button">Send my number 🎁</button>
      <p class="sm" id="phm" aria-live="polite"></p>
    </div>

    <p class="sm byline">Merry Christmas from <b class="brand brandName"></b> 🎄</p>
    <div class="row">
      <button class="btn" id="again" type="button">Play again</button>
      <button class="btn alt" id="share" type="button">Challenge a friend</button>
    </div>
  </div>
</div>

<script>
/* ===== SETTINGS =====
   LOGO: transparent logo file in the SAME folder as this page (or a full https:// address).
   BG_IMAGE: your background picture (portrait 2:3, e.g. 1080x1620) in the same folder.
             If the file is missing, the game uses its own drawn night sky.
   VOICE_FILE: path of your voice mp3, e.g. "voice.mp3". Empty "" = no voice (game goes straight to 3-2-1).
   API: folder of track.php / start.php / finish.php / contact.php. "" = same folder as this page.
   TOP_N: players up to this rank are asked for their phone number.
   BRAND: company name.
   RUN_KEY_SPEED, RUN_FOLLOW, JUMP_POWER, GRAVITY, AIR_BONUS: controls.
   SANTA_SPEED, SANTA_SPEEDUP, FALL_SPEED: difficulty.
   VOICE_MAX: longest time (ms) to wait for the voice file. */
var LOGO = "gcb-logo.png";
var BG_IMAGE = "test.jpeg";
var VOICE_FILE = "";
var API = "";
var TOP_N = 10;
var BRAND = "GCB Brands";
var RUN_KEY_SPEED = 750;
var RUN_FOLLOW = 32;
var JUMP_POWER = 820;
var GRAVITY = 2400;
var AIR_BONUS = 1;
var SANTA_SPEED = 110;
var SANTA_SPEEDUP = 2;
var FALL_SPEED = 120;
var VOICE_MAX = 14000;

(function(){
"use strict";
var W=400,H=600,GAME=30,B=H-22,MOUTH=B-156;
var FLY_Y=178;
function flyY(){return FLY_Y+Math.sin(wph*.35)*8}
var c=document.getElementById("c"),ctx=c.getContext("2d");
var dpr=Math.min(2,window.devicePixelRatio||1);
c.width=W*dpr; c.height=H*dpr;

/* logo + brand name */
document.querySelectorAll(".brandName").forEach(function(e){e.textContent=BRAND});
var logoImg=new Image();
document.querySelectorAll(".plogo").forEach(function(im){im.alt=BRAND;if(LOGO){im.onload=function(){im.hidden=false};im.onerror=function(){im.hidden=true};im.src=LOGO}});
if(LOGO)logoImg.src=LOGO;
var owner="";

/* ---------- backend tracking (clicks, plays, scores, phone) ---------- */
var VID=(function(){try{var v=localStorage.getItem("gcbVid");if(!v){v=(self.crypto&&crypto.randomUUID)?crypto.randomUUID():String(Date.now())+Math.random().toString(16).slice(2);localStorage.setItem("gcbVid",v)}return v}catch(e){return "anon"}})();
var play=null,lastPlay=null,gameNo=0,finishP=null;
function post(p,d){return fetch(API+p,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(d),keepalive:true}).then(function(r){return r.json()}).catch(function(){return null})}
post("track.php",{vid:VID});
function startPlay(){play=null;post("start.php",{vid:VID,name:name}).then(function(r){if(r&&r.play_id)play=r})}
/* finish.php should answer: {top:{player_name,score}, rank:<number>}  (rank = this play's position in the list) */
function finishPlay(){
  if(!play)return;var p=play,g=gameNo;play=null;lastPlay=p;if(score>0)showTop10();
  finishP=post("finish.php",{play_id:p.play_id,token:p.token,score:score}).then(function(r){
    if(!r||g!==gameNo)return;
    if(r.top)document.getElementById("tp").textContent="👑 Top player: "+r.top.player_name+" — "+r.top.score;
  });
}
function showTop10(){
  var box=document.getElementById("t10");
  document.getElementById("t10h").textContent="🎉 You may be in the Top "+TOP_N+"!";
  document.getElementById("t10s").textContent="We will contact you. Please give your mobile number.";
  document.getElementById("phm").textContent="";document.getElementById("phm").className="sm";
  document.getElementById("ph").hidden=false;
  var b=document.getElementById("phgo");b.hidden=false;b.disabled=false;
  box.hidden=false;document.getElementById("end").classList.add("has10");
}
function cleanPhone(v){
  var d=String(v).replace(/\D/g,"");
  if(d.length>10&&d.indexOf("91")===0)d=d.slice(2);
  if(d.length===11&&d.charAt(0)==="0")d=d.slice(1);
  return /^[6-9]\d{9}$/.test(d)?d:"";
}
/* waits for the score to be saved first; if the server still says "not_finished", saves the score again and retries once */
function sendContact(ph,retried){
  return post("contact.php",{play_id:lastPlay.play_id,token:lastPlay.token,phone:ph,name:name,score:score}).then(function(r){
    if(r&&r.ok)return r;
    if(!retried&&r&&r.why==="not_finished"&&lastPlay)
      return post("finish.php",{play_id:lastPlay.play_id,token:lastPlay.token,score:score}).then(function(){return sendContact(ph,true)});
    return r;
  });
}
function sendPhone(){
  var inp=document.getElementById("ph"),msg=document.getElementById("phm"),btn=document.getElementById("phgo");
  var ph=cleanPhone(inp.value);
  if(!ph){msg.className="sm";msg.textContent="Please type a valid 10-digit mobile number.";inp.focus();return}
  if(!lastPlay){msg.textContent="Sorry, please try again.";return}
  btn.disabled=true;msg.className="sm";msg.textContent="Sending…";
  (finishP||Promise.resolve()).then(function(){return sendContact(ph,false)}).then(function(r){
    if(r&&r.ok){
      inp.hidden=true;btn.hidden=true;
      document.getElementById("t10s").textContent="";
      msg.className="ok";msg.textContent="✅ Thank you, "+name+"! We will contact you soon.";
    }else{btn.disabled=false;msg.className="sm";msg.textContent="Could not send. Please try again. ("+(r?(r.why||"error"):"no answer from contact.php")+")"}
  });
}
document.getElementById("phgo").addEventListener("click",sendPhone);
document.getElementById("ph").addEventListener("keydown",function(e){e.stopPropagation();if(e.key==="Enter")sendPhone()});
document.getElementById("ph").addEventListener("input",function(){
  var d=this.value.replace(/\D/g,"");
  if(d.length>10&&d.indexOf("91")===0)d=d.slice(2);
  if(d.length>10&&d.charAt(0)==="0")d=d.slice(1);
  this.value=d.slice(0,10);
});

/* ---------- static background ---------- */
var bg=document.createElement("canvas"); bg.width=W*dpr; bg.height=H*dpr;
(function(){
  var b=bg.getContext("2d"); b.scale(dpr,dpr);
  var g=b.createLinearGradient(0,0,0,H);
  g.addColorStop(0,"#060a22");g.addColorStop(.55,"#1a2455");g.addColorStop(1,"#3f4c8a");
  b.fillStyle=g;b.fillRect(0,0,W,H);
  var s=7;function rnd(){s=(s*9301+49297)%233280;return s/233280}
  b.fillStyle="#fff";
  for(var i=0;i<80;i++){b.globalAlpha=.25+rnd()*.75;var z=.8+rnd()*1.6;b.fillRect(rnd()*W,rnd()*340,z,z)}
  b.globalAlpha=1;
  var mg=b.createRadialGradient(325,92,10,325,92,85);mg.addColorStop(0,"rgba(255,246,214,.55)");mg.addColorStop(1,"rgba(255,246,214,0)");
  b.fillStyle=mg;b.fillRect(235,2,180,180);
  b.fillStyle="#fff6d6";b.beginPath();b.arc(325,92,27,0,7);b.fill();
  b.fillStyle="rgba(200,190,150,.35)";[[316,84,5],[334,98,4],[322,102,3]].forEach(function(q){b.beginPath();b.arc(q[0],q[1],q[2],0,7);b.fill()});
  b.fillStyle="#222d68";b.beginPath();b.moveTo(0,470);
  b.bezierCurveTo(90,430,170,480,250,455);b.bezierCurveTo(320,435,370,470,400,450);b.lineTo(400,600);b.lineTo(0,600);b.fill();
  function pine(x,y,h,w){b.fillStyle="#12331f";for(var k=0;k<3;k++){var yy=y-k*h*.28;b.beginPath();b.moveTo(x,yy-h*.42);b.lineTo(x+w*(1-k*.22),yy);b.lineTo(x-w*(1-k*.22),yy);b.fill();}
    b.fillStyle="rgba(255,255,255,.75)";b.beginPath();b.moveTo(x,y-h*1.26);b.lineTo(x+w*.3,y-h*1.0);b.lineTo(x-w*.3,y-h*1.0);b.fill();}
  function house(x,y,w,h,col){
    b.fillStyle=col;b.fillRect(x,y-h,w,h);
    b.fillStyle="#f2f5ff";b.beginPath();b.moveTo(x-5,y-h);b.lineTo(x+w/2,y-h-w*.38);b.lineTo(x+w+5,y-h);b.closePath();b.fill();
    b.fillStyle="#ffd36b";b.fillRect(x+w*.14,y-h*.7,w*.22,h*.28);b.fillRect(x+w*.64,y-h*.7,w*.22,h*.28);
    b.fillStyle="rgba(255,211,107,.18)";b.beginPath();b.arc(x+w*.25,y-h*.56,16,0,7);b.arc(x+w*.75,y-h*.56,16,0,7);b.fill();
    b.fillStyle="#4a2a17";b.fillRect(x+w*.42,y-h*.46,w*.16,h*.46);
  }
  pine(18,520,70,22);pine(382,525,80,24);pine(150,515,50,16);
  house(40,540,56,38,"#8c3b3b");house(300,538,60,40,"#3b6a8c");house(120,534,46,30,"#8c6a3b");house(232,536,50,34,"#4f7a4f");
  var sg=b.createLinearGradient(0,540,0,600);sg.addColorStop(0,"#eef3ff");sg.addColorStop(1,"#b9c6ee");
  b.fillStyle=sg;b.beginPath();b.moveTo(0,565);b.bezierCurveTo(100,548,200,572,300,556);b.bezierCurveTo(350,548,380,556,400,552);b.lineTo(400,600);b.lineTo(0,600);b.fill();
})();
/* your own background picture replaces the drawn scene (covers the whole game area) */
if(BG_IMAGE){var bi=new Image();bi.onload=function(){
  var b=bg.getContext("2d");b.setTransform(dpr,0,0,dpr,0,0);
  var s=Math.max(W/bi.width,H/bi.height),w=bi.width*s,h=bi.height*s;
  b.drawImage(bi,(W-w)/2,(H-h)/2,w,h);
  var g=b.createLinearGradient(0,0,0,H);g.addColorStop(0,"rgba(6,10,34,.45)");g.addColorStop(1,"rgba(6,10,34,.15)");
  b.fillStyle=g;b.fillRect(0,0,W,H)};bi.onerror=function(){};bi.src=BG_IMAGE}

/* ---------- sound (made inside the browser) ---------- */
var AC=null,master=null,muted=false,autoT=null;
try{var AX=window.AudioContext||window.webkitAudioContext;AC=new AX();master=AC.createGain();master.gain.value=.5;master.connect(AC.destination)}catch(e){AC=null}
function unlock(){
  if(!AC||AC.state==="running")return Promise.resolve();
  var p;try{p=AC.resume()}catch(e){return Promise.resolve()}
  return Promise.race([Promise.resolve(p).catch(function(){}),new Promise(function(r){setTimeout(r,300)})]);
}
["pointerup","touchend","click","keydown"].forEach(function(ev){addEventListener(ev,unlock,true)});
function tone(f,d,type,vol,delay,to){
  if(!AC||muted||AC.state!=="running")return;
  var t0=AC.currentTime+(delay||0),o=AC.createOscillator(),g=AC.createGain();
  o.type=type||"sine";o.frequency.setValueAtTime(f,t0);
  if(to)o.frequency.exponentialRampToValueAtTime(to,t0+d);
  g.gain.setValueAtTime(.0001,t0);g.gain.exponentialRampToValueAtTime(vol||.25,t0+.012);g.gain.exponentialRampToValueAtTime(.0001,t0+d);
  o.connect(g);g.connect(master);o.start(t0);o.stop(t0+d+.05);
}
var SCALE=[523,587,659,784,880,1047,1175,1319];
function sfx(k){
  try{
    if(k==="gift"){var f=SCALE[(Math.max(1,combo)-1)%8];tone(f,.2,"triangle",.28);tone(f*2,.14,"sine",.1,.02)}
    else if(k==="candy"){tone(988,.1,"square",.1);tone(1319,.2,"triangle",.2,.08)}
    else if(k==="star"){[659,784,988,1319,1568].forEach(function(f,i){tone(f,.2,"sine",.22,i*.07)})}
    else if(k==="coal"){tone(200,.4,"sawtooth",.25,0,55);tone(110,.35,"square",.12,0,50)}
    else if(k==="tick"){tone(1200,.05,"square",.07)}
    else if(k==="beep"){tone(660,.14,"sine",.2)}
    else if(k==="go"){[523,659,784,1047].forEach(function(f,i){tone(f,.18,"triangle",.22,i*.09)})}
    else if(k==="win"){[523,659,784,1047,784,1047,1319].forEach(function(f,i){tone(f,i===6?.5:.16,"triangle",.25,i*.13)})}
    else if(k==="lose"){[392,349,311,262].forEach(function(f,i){tone(f,.22,"triangle",.2,i*.16)})}
    else if(k==="jump"){tone(320,.2,"sine",.22,0,780)}
    else if(k==="land"){tone(150,.09,"triangle",.16,0,90)}
    else if(k==="drop"){tone(900,.08,"sine",.07,0,600)}
  }catch(e){}
}
var sndBtn=document.getElementById("snd");
try{muted=localStorage.getItem("santaMute")==="1"}catch(e){}
function paintSnd(){sndBtn.textContent=muted?"🔇":"🔊"}
sndBtn.addEventListener("click",function(e){e.stopPropagation();muted=!muted;try{localStorage.setItem("santaMute",muted?"1":"0")}catch(_){}paintSnd();if(!muted)unlock()});
paintSnd();

/* ---------- voice wish: ONLY plays your mp3 (VOICE_FILE). No file = no voice, game goes to 3-2-1 ---------- */
var talkTimers=[],wishAudio=null;
function clearTalk(){talkTimers.forEach(clearTimeout);talkTimers=[]}
function stopSpeech(){clearTalk();try{if(wishAudio){wishAudio.pause();wishAudio=null}}catch(e){}}
function speakWish(done){
  if(!VOICE_FILE||muted){done();return}
  var fired=false;
  function fin(){if(fired)return;fired=true;clearTalk();done()}
  try{
    wishAudio=new Audio(VOICE_FILE);wishAudio.onended=fin;wishAudio.onerror=fin;
    var p=wishAudio.play();if(p&&p.catch)p.catch(fin);
    talkTimers.push(setTimeout(fin,VOICE_MAX));
  }catch(e){fin()}
}

var mode="idle",t=GAME,score=0,lives=3,combo=0,elapsed=0,spawnT=.6,shake=0,sx=W/2,tx=W/2,best=0,name="Friend";
var items=[],parts=[],texts=[],flakes=[],keys={l:0,r:0};
var vel=0,runPhase=0,jy=0,jv=0;
var sax=W/2,sdir=1,wph=0;
try{best=parseInt(localStorage.getItem("santaBest")||"0",10)||0}catch(e){}
for(var i=0;i<70;i++)flakes.push({x:Math.random()*W,y:Math.random()*H,r:.8+Math.random()*2.2,v:18+Math.random()*40,p:Math.random()*6});
var COLS=["#e63946","#2a9d8f","#f4a261","#4361ee","#9b5de5","#06d6a0"];
var REACT=["👍","🙌","❤️","🫶"],reactN=0;

function rr(x,y,w,h,r){ctx.beginPath();ctx.moveTo(x+r,y);ctx.arcTo(x+w,y,x+w,y+h,r);ctx.arcTo(x+w,y+h,x,y+h,r);ctx.arcTo(x,y+h,x,y,r);ctx.arcTo(x,y,x+w,y,r);ctx.closePath();ctx.fill();}
function burst(x,y,col,n){for(var i=0;i<n;i++){var a=Math.random()*6.28,v=40+Math.random()*120;parts.push({x:x,y:y,vx:Math.cos(a)*v,vy:Math.sin(a)*v-40,l:.6+Math.random()*.4,col:col,r:1.5+Math.random()*2.5})}}
function say(x,y,s,col){texts.push({x:x,y:y,s:s,col:col,l:1})}
/* reaction emoji (thumbs up / hi-five / heart / heart hands) pops out of the caught gift */
function react(x,y){
  var e=(combo>0&&combo%5===0)?"🙌":REACT[reactN++%REACT.length];
  texts.push({x:x,y:y,s:e,col:"#fff",l:1.1,big:true});
}
function spawn(){
  var r=Math.random(),type=r<.62?"gift":r<.8?"coal":r<.92?"candy":"star";
  var dx=sax-sdir*21,dy=flyY()-12;
  items.push({type:type,x:dx,y:dy,vy:FALL_SPEED+elapsed*3+Math.random()*50,rot:Math.random()*6,vr:(Math.random()-.5)*3,ph:Math.random()*6,col:COLS[(Math.random()*COLS.length)|0]});
  burst(dx,dy,"#fff",3);sfx("drop");
}
function jump(){
  if(mode!=="play"||jy>0||jv>0)return;
  jv=JUMP_POWER;sfx("jump");
  burst(sx,B,"#fff",6);
}

/* ---------- drawing ---------- */
function drawItem(it){
  ctx.save();ctx.translate(it.x,it.y);ctx.rotate(it.type==="star"?it.rot:Math.sin(it.rot)*.5);
  if(it.type==="gift"){
    ctx.fillStyle="rgba(0,0,0,.18)";rr(-12,-11,26,26,3);
    ctx.fillStyle=it.col;rr(-13,-13,26,26,3);
    ctx.fillStyle="rgba(255,255,255,.22)";ctx.fillRect(-13,-13,26,6);
    ctx.fillStyle="#ffe27a";ctx.fillRect(-3,-13,6,26);ctx.fillRect(-13,-3,26,6);
    ctx.beginPath();ctx.ellipse(-5,-16,5,3.5,-.5,0,7);ctx.ellipse(5,-16,5,3.5,.5,0,7);ctx.fill();
  }else if(it.type==="coal"){
    ctx.fillStyle="rgba(255,60,40,.3)";ctx.beginPath();ctx.arc(0,0,20,0,7);ctx.fill();
    ctx.fillStyle="rgba(255,255,255,.92)";ctx.beginPath();ctx.arc(0,0,13,0,7);ctx.fill();
    ctx.strokeStyle="#e01e2d";ctx.lineWidth=5;ctx.lineCap="round";
    ctx.beginPath();ctx.arc(0,0,12,0,7);ctx.stroke();
    ctx.beginPath();ctx.moveTo(-8.5,-8.5);ctx.lineTo(8.5,8.5);ctx.stroke();
  }else if(it.type==="candy"){
    ctx.lineCap="round";ctx.lineWidth=7;ctx.strokeStyle="#fff";
    ctx.beginPath();ctx.moveTo(-4,14);ctx.lineTo(-4,-5);ctx.arc(2,-5,6,Math.PI,0);ctx.stroke();
    ctx.setLineDash([4,5]);ctx.strokeStyle="#e63946";ctx.stroke();ctx.setLineDash([]);
  }else{
    ctx.fillStyle="rgba(255,220,100,.3)";ctx.beginPath();ctx.arc(0,0,22,0,7);ctx.fill();
    ctx.fillStyle="#ffd166";ctx.strokeStyle="#ffb703";ctx.lineWidth=2;ctx.beginPath();
    for(var i=0;i<10;i++){var a=-1.5708+i*.6283,r=i%2?6:15;ctx.lineTo(Math.cos(a)*r,Math.sin(a)*r)}
    ctx.closePath();ctx.fill();ctx.stroke();
  }
  ctx.restore();
}

function flyer(x,dir){
  var g=wph;
  ctx.save();ctx.translate(x,flyY());ctx.rotate(Math.cos(wph*.35)*.05*dir);ctx.scale(dir*.55,.55);
  ctx.lineCap="round";ctx.lineJoin="round";
  ctx.strokeStyle="#ffd166";ctx.lineWidth=2;ctx.beginPath();ctx.moveTo(28,-26);ctx.lineTo(52,-30);ctx.stroke();
  ctx.lineWidth=1.5;ctx.beginPath();ctx.moveTo(30,-50);ctx.quadraticCurveTo(52,-52,86,-46);ctx.stroke();
  ctx.strokeStyle="#6b4423";ctx.lineWidth=5;
  [[62,0],[69,1.6],[88,.8],[95,2.4]].forEach(function(l){
    var a=g+l[1],fx=l[0]+Math.sin(a)*9,fy=-6-Math.max(0,Math.cos(a))*6;
    ctx.beginPath();ctx.moveTo(l[0],-22);ctx.lineTo(fx,fy);ctx.stroke();
  });
  ctx.fillStyle="#8b5a2b";ctx.beginPath();ctx.ellipse(78,-32,27,14,0,0,7);ctx.fill();
  ctx.fillStyle="#b98a58";ctx.beginPath();ctx.ellipse(78,-27,20,7,0,0,7);ctx.fill();
  ctx.fillStyle="#fff";ctx.beginPath();ctx.arc(51,-36,5,0,7);ctx.fill();
  ctx.strokeStyle="#e63946";ctx.lineWidth=3;ctx.beginPath();ctx.moveTo(88,-44);ctx.lineTo(88,-20);ctx.stroke();
  ctx.fillStyle="#ffd166";ctx.beginPath();ctx.arc(88,-22,3,0,7);ctx.fill();
  ctx.strokeStyle="#8b5a2b";ctx.lineWidth=11;ctx.beginPath();ctx.moveTo(94,-38);ctx.lineTo(104,-50);ctx.stroke();
  ctx.fillStyle="#8b5a2b";ctx.beginPath();ctx.arc(108,-54,9,0,7);ctx.fill();
  ctx.beginPath();ctx.ellipse(101,-62,3,6,-.5,0,7);ctx.fill();
  ctx.fillStyle="#6b4423";ctx.beginPath();ctx.ellipse(116,-51,7,5.5,.2,0,7);ctx.fill();
  ctx.fillStyle="rgba(255,60,60,.35)";ctx.beginPath();ctx.arc(122,-51,8,0,7);ctx.fill();
  ctx.fillStyle="#ff2b2b";ctx.beginPath();ctx.arc(122,-51,3.6,0,7);ctx.fill();
  ctx.fillStyle="#111";ctx.beginPath();ctx.arc(110,-57,1.6,0,7);ctx.fill();
  ctx.strokeStyle="#e3d3aa";ctx.lineWidth=2.5;ctx.beginPath();
  ctx.moveTo(104,-61);ctx.lineTo(100,-79);ctx.moveTo(101,-72);ctx.lineTo(93,-77);
  ctx.moveTo(110,-62);ctx.lineTo(114,-80);ctx.moveTo(113,-73);ctx.lineTo(120,-77);ctx.stroke();
  ctx.strokeStyle="#ffd166";ctx.lineWidth=3.5;ctx.beginPath();
  ctx.moveTo(-54,-6);ctx.lineTo(26,-6);ctx.quadraticCurveTo(42,-6,38,-22);ctx.stroke();
  ctx.lineWidth=2.5;ctx.beginPath();ctx.moveTo(-30,-12);ctx.lineTo(-30,-6);ctx.moveTo(8,-12);ctx.lineTo(8,-6);ctx.stroke();
  ctx.fillStyle="#c1121f";ctx.beginPath();
  ctx.moveTo(-52,-42);ctx.lineTo(28,-42);ctx.quadraticCurveTo(38,-20,24,-12);ctx.lineTo(-44,-12);ctx.quadraticCurveTo(-56,-22,-52,-42);ctx.closePath();ctx.fill();
  ctx.fillStyle="#ffd166";ctx.fillRect(-52,-44,80,4);
  ctx.fillStyle="rgba(255,255,255,.14)";ctx.fillRect(-46,-34,64,4);
  ctx.fillStyle="#e63946";ctx.fillRect(-50,-66,11,11);ctx.fillStyle="#4361ee";ctx.fillRect(-37,-64,10,10);ctx.fillStyle="#2a9d8f";ctx.fillRect(-44,-74,9,9);
  ctx.fillStyle="#8b5a2b";ctx.beginPath();ctx.ellipse(-38,-52,17,19,-.25,0,7);ctx.fill();
  ctx.fillStyle="rgba(255,255,255,.12)";ctx.beginPath();ctx.ellipse(-43,-56,5,9,-.25,0,7);ctx.fill();
  ctx.strokeStyle="#ffd166";ctx.lineWidth=3;ctx.beginPath();ctx.moveTo(-46,-66);ctx.lineTo(-30,-65);ctx.stroke();
  ctx.fillStyle="#d62828";rr(-14,-78,30,38,11);
  ctx.fillStyle="#fff";rr(-15,-46,32,6,3);
  ctx.fillStyle="#111";ctx.fillRect(-14,-62,30,6);ctx.fillStyle="#ffd166";ctx.fillRect(-3,-63,8,8);
  ctx.strokeStyle="#d62828";ctx.lineWidth=7;ctx.beginPath();ctx.moveTo(12,-68);ctx.lineTo(30,-52);ctx.stroke();
  ctx.fillStyle="#fff";ctx.beginPath();ctx.arc(31,-51,4.5,0,7);ctx.fill();
  ctx.fillStyle="#fff";ctx.beginPath();ctx.ellipse(1,-76,10,9,0,0,7);ctx.fill();
  ctx.fillStyle="#ffd7b5";ctx.beginPath();ctx.arc(1,-82,7.5,0,7);ctx.fill();
  ctx.fillStyle="#222";ctx.beginPath();ctx.arc(-1.5,-83.5,1.1,0,7);ctx.arc(4.5,-83.5,1.1,0,7);ctx.fill();
  ctx.fillStyle="#f4a09a";ctx.beginPath();ctx.arc(1.5,-81,1.8,0,7);ctx.fill();
  ctx.fillStyle="#fff";ctx.beginPath();ctx.ellipse(1.5,-78,5,2.2,0,0,7);ctx.fill();
  ctx.fillStyle="#d62828";ctx.beginPath();ctx.moveTo(-6,-88);ctx.quadraticCurveTo(0,-108,13,-102);ctx.lineTo(9,-88);ctx.closePath();ctx.fill();
  ctx.fillStyle="#fff";rr(-7,-91,19,5,2.5);ctx.beginPath();ctx.arc(13,-102,4,0,7);ctx.fill();
  ctx.restore();
}

function sack(){
  ctx.fillStyle="#c1121f";ctx.beginPath();
  ctx.moveTo(-37,-154);ctx.bezierCurveTo(-54,-138,-42,-122,-27,-116);
  ctx.quadraticCurveTo(0,-109,27,-116);ctx.bezierCurveTo(42,-122,54,-138,37,-154);ctx.closePath();ctx.fill();
  ctx.fillStyle="rgba(255,255,255,.14)";ctx.beginPath();ctx.ellipse(-22,-136,8,16,.35,0,7);ctx.fill();
  ctx.fillStyle="rgba(90,0,10,.22)";ctx.beginPath();ctx.ellipse(26,-130,9,18,-.3,0,7);ctx.fill();
  ctx.strokeStyle="rgba(90,0,10,.35)";ctx.lineWidth=1.5;ctx.beginPath();
  ctx.moveTo(-12,-146);ctx.quadraticCurveTo(-16,-132,-10,-119);ctx.moveTo(14,-146);ctx.quadraticCurveTo(18,-132,12,-119);ctx.stroke();
  ctx.strokeStyle="#ffd166";ctx.lineWidth=4;ctx.lineCap="round";ctx.beginPath();
  ctx.moveTo(-45,-132);ctx.quadraticCurveTo(0,-121,45,-132);ctx.stroke();
  ctx.fillStyle="#ffd166";ctx.beginPath();
  for(var i=0;i<10;i++){var a=-1.5708+i*.6283,r=i%2?3.6:8;ctx.lineTo(Math.cos(a)*r,-139+Math.sin(a)*r)}
  ctx.closePath();ctx.fill();
  ctx.fillStyle="#fff";ctx.beginPath();ctx.ellipse(0,-154,39,9,0,0,7);ctx.fill();
  ctx.fillStyle="#4a0710";ctx.beginPath();ctx.ellipse(0,-154,32,5.5,0,0,7);ctx.fill();
  ctx.fillStyle="#fff";
  for(var k=0;k<=6;k++){var q=k*Math.PI/6;ctx.beginPath();ctx.arc(Math.cos(q)*38,-154+Math.sin(q)*8.5,5.2,0,7);ctx.fill()}
}

var shirtFor=null,shirtLabel="Friend",shirtSize=11;
function fitShirt(){
  if(shirtFor===owner)return;
  shirtFor=owner;shirtLabel=(owner||"").trim()||"Friend";
  ctx.save();ctx.font="800 11px system-ui,sans-serif";
  var w=ctx.measureText(shirtLabel).width;
  shirtSize=w>38?Math.max(5,11*38/w):11;
  ctx.restore();
}

function human(x){
  ctx.save();ctx.translate(x,B);
  fitShirt();
  var SKIN="#f0c08a",HAIR="#2b1b12",SHIRT="#2a6fdb",JEANS="#34476b";
  var air=jy>0,
      run=air?0:Math.min(1,Math.abs(vel)/150),
      sw=Math.sin(runPhase)*9*run,
      l1=Math.max(0,Math.sin(runPhase))*6*run,
      l2=Math.max(0,-Math.sin(runPhase))*6*run,
      lean=Math.max(-.22,Math.min(.22,vel/2200));
  if(air){l1=l2=9;sw=0}
  var shr=Math.max(.4,1-jy/260);
  ctx.fillStyle="rgba(0,0,0,"+(.2*shr)+")";ctx.beginPath();ctx.ellipse(0,2,30*shr,6*shr,0,0,7);ctx.fill();
  ctx.translate(0,-jy-Math.abs(Math.sin(runPhase))*4*run);
  ctx.rotate(lean);
  ctx.fillStyle="#f4f4f4";rr(-17+sw,-10-l1,15,10,4);rr(2-sw,-10-l2,15,10,4);
  ctx.fillStyle="#d0d0d0";ctx.fillRect(-17+sw,-4-l1,15,2);ctx.fillRect(2-sw,-4-l2,15,2);
  ctx.fillStyle=JEANS;ctx.fillRect(-15+sw*.6,-30-l1,12,21);ctx.fillRect(3-sw*.6,-30-l2,12,21);
  ctx.strokeStyle=SHIRT;ctx.lineWidth=11;ctx.lineCap="round";ctx.beginPath();
  if(air){ctx.moveTo(-18,-64);ctx.lineTo(-33,-114);ctx.moveTo(18,-64);ctx.lineTo(33,-114)}
  else{ctx.moveTo(-18,-64);ctx.lineTo(-29,-104);ctx.moveTo(18,-64);ctx.lineTo(29,-104)}
  ctx.stroke();
  ctx.fillStyle=SKIN;ctx.beginPath();
  if(air){ctx.arc(-33,-118,6.5,0,7);ctx.arc(33,-118,6.5,0,7)}else{ctx.arc(-29,-108,6.5,0,7);ctx.arc(29,-108,6.5,0,7)}
  ctx.fill();
  ctx.fillStyle=SHIRT;rr(-23,-74,46,48,14);
  ctx.fillStyle="rgba(255,255,255,.18)";ctx.fillRect(-23,-40,46,4);
  ctx.fillStyle="#fff";ctx.textAlign="center";ctx.textBaseline="middle";
  ctx.font="800 "+shirtSize.toFixed(1)+"px system-ui,sans-serif";ctx.fillText(shirtLabel,0,-54);
  ctx.fillStyle=SKIN;ctx.fillRect(-4,-82,8,10);
  ctx.beginPath();ctx.arc(0,-92,12,0,7);ctx.fill();
  ctx.beginPath();ctx.arc(-12,-91,2.6,0,7);ctx.arc(12,-91,2.6,0,7);ctx.fill();
  ctx.fillStyle=HAIR;ctx.beginPath();ctx.arc(0,-94,12.8,Math.PI,0);ctx.closePath();ctx.fill();
  ctx.beginPath();ctx.moveTo(-12,-94);ctx.quadraticCurveTo(-3,-99,9,-95);ctx.lineTo(12,-94);ctx.lineTo(-12,-94);ctx.fill();
  ctx.fillStyle="#222";ctx.beginPath();ctx.arc(-4.2,-92,1.5,0,7);ctx.arc(4.2,-92,1.5,0,7);ctx.fill();
  ctx.strokeStyle="#a0522d";ctx.lineWidth=1.6;ctx.beginPath();ctx.arc(0,-90,4.4,.25,Math.PI-.25);ctx.stroke();
  sack();
  ctx.restore();
}

/* HUD: LEFT = score, hearts, player name, best. RIGHT = time left (big) + bar across the top.
   Left/right keeps the thumb-free corners readable on phones and desktop. */
function hudName(){
  var s=(owner||"Friend").trim()||"Friend";ctx.font="700 14px system-ui,sans-serif";
  if(ctx.measureText(s).width<=105)return s;
  while(s.length>1&&ctx.measureText(s+"…").width>105)s=s.slice(0,-1);
  return s+"…";
}
function hud(){
  ctx.textBaseline="alphabetic";
  ctx.fillStyle="rgba(255,255,255,.15)";ctx.fillRect(0,0,W,6);
  ctx.fillStyle=t<8?"#ff6b6b":"#ffd166";ctx.fillRect(0,0,W*Math.max(0,t)/GAME,6);
  ctx.font="800 24px system-ui,sans-serif";ctx.textAlign="left";ctx.fillStyle="#fff";ctx.fillText("🎁 "+score,14,36);
  ctx.textAlign="right";ctx.font="800 26px system-ui,sans-serif";ctx.fillStyle=t<8?"#ff6b6b":"#fff";
  ctx.fillText("⏱ "+Math.ceil(Math.max(0,t))+"s",W-14,36);
  ctx.textAlign="left";ctx.font="22px system-ui,sans-serif";
  for(var i=0;i<3;i++){ctx.fillStyle=i<lives?"#ff4d5e":"rgba(255,255,255,.25)";ctx.fillText("♥",14+i*24,62)}
  ctx.font="700 14px system-ui,sans-serif";ctx.fillStyle="#ffd166";ctx.fillText("👤 "+hudName(),14,84);
  if(best>0){ctx.font="600 13px system-ui,sans-serif";ctx.fillStyle="#b9c2ee";ctx.fillText("Best "+best,14,102)}
  if(combo>=5){ctx.textAlign="center";ctx.fillStyle="#ffd166";ctx.font="800 18px system-ui,sans-serif";ctx.fillText("COMBO ×"+Math.min(4,1+Math.floor(combo/5)),W/2,38)}
}

/* ---------- game logic ---------- */
function over(){
  mode="over";finishPlay();sfx(score>=25?"win":"lose");
  var nb=false;if(score>best){best=score;nb=true;try{localStorage.setItem("santaBest",String(best))}catch(e){}}
  document.getElementById("eh").textContent=(score>=25?"Fantastic, ":"Well played, ")+name+"!";
  document.getElementById("es").textContent=score;
  var bd=score>=45?["🥇","Gold Santa Helper","You reached the top!"]:score>=25?["🥈","Silver Santa Helper","Only "+(45-score)+" more points for Gold!"]:score>=10?["🥉","Bronze Santa Helper","Only "+(25-score)+" more points for Silver!"]:["🎅","Santa’s Trainee","Only "+(10-score)+" more points for Bronze!"];
  document.getElementById("eb").textContent=bd[0]+" "+bd[1]+" — "+bd[2];
  document.getElementById("again").textContent=best>0?"Play again: beat "+best+"!":"Play again";
  document.getElementById("em").textContent=nb&&score>0?"🏆 New best score!":"Your best: "+best;
  setTimeout(function(){document.getElementById("end").hidden=false},450);
}
function begin(){
  if(mode==="play")return;clearTimeout(autoT);stopSpeech();runId++;gameNo++;phase="play";name=owner||"Friend";sfx("go");startPlay();document.getElementById("tp").textContent="";
  document.getElementById("t10").hidden=true;document.getElementById("end").classList.remove("has10");lastPlay=null;
  t=GAME;score=0;lives=3;combo=0;elapsed=0;spawnT=.8;items=[];parts=[];texts=[];sx=tx=W/2;vel=0;jy=0;jv=0;sax=W/2;sdir=1;
  document.getElementById("start").hidden=true;document.getElementById("end").hidden=true;mode="play";
}
function step(dt){
  flakes.forEach(function(f){f.y+=f.v*dt;f.x+=Math.sin(f.p+f.y*.02)*10*dt;if(f.y>H){f.y=-4;f.x=Math.random()*W}});

  var sp=SANTA_SPEED+(mode==="play"?Math.min(70,elapsed*SANTA_SPEEDUP):0);
  sax+=sdir*sp*dt;
  if(sax>W-72){sax=W-72;sdir=-1}
  if(sax<72){sax=72;sdir=1}
  wph+=sp*dt*.07;

  var psx=sx;
  if(mode==="play"){
    var pt=Math.ceil(t);t-=dt;elapsed+=dt;if(t>0&&Math.ceil(t)<pt&&Math.ceil(t)<=5)sfx("tick");
    if(t<=0||lives<=0){over();}
    tx=Math.max(36,Math.min(W-36,tx+(keys.r-keys.l)*RUN_KEY_SPEED*dt));
    sx+=(tx-sx)*Math.min(1,dt*RUN_FOLLOW);
    spawnT-=dt;if(spawnT<=0){spawn();spawnT=Math.max(.35,.8-elapsed*.012)}
  }else{sx+=(W/2+Math.sin(performance.now()/900)*40-sx)*Math.min(1,dt*3)}
  vel=dt>0?(sx-psx)/dt:0;
  runPhase+=Math.min(Math.abs(vel),900)*dt*.06;

  if(jy>0||jv>0){
    jv-=GRAVITY*dt;jy+=jv*dt;
    if(jy<=0){jy=0;jv=0;if(mode==="play"){sfx("land");burst(sx,B,"#fff",5)}}
  }
  var my=MOUTH-jy;

  for(var i=items.length-1;i>=0;i--){
    var it=items[i];it.y+=it.vy*dt;it.x+=Math.sin(it.ph+it.y*.02)*14*dt;it.rot+=it.vr*dt;
    if(mode!=="play"){if(it.y>H)items.splice(i,1);continue}
    if(it.y>=my-6&&it.y<=my+22&&Math.abs(it.x-sx)<44){
      items.splice(i,1);
      if(it.type==="coal"){lives--;combo=0;shake=.3;burst(sx,my,"#555",14);say(sx,my-20,"Ouch!","#ff6b6b");sfx("coal")}
      else{
        combo++;var m=Math.min(4,1+Math.floor(combo/5)),p=it.type==="gift"?m:it.type==="candy"?2*m:5;
        var air=jy>20&&it.type!=="star"?AIR_BONUS:0;
        p+=air;score+=p;
        if(it.type==="star"){t=Math.min(GAME+10,t+2);say(sx,my-20,"+5  +2s","#ffd166");burst(sx,my,"#ffd166",22);sfx("star")}
        else{say(sx,my-20,"+"+p+(air?" 🦘":""),"#fff");burst(sx,my,it.type==="candy"?"#fff":it.col,10);sfx(it.type==="candy"?"candy":"gift")}
        react(sx+(Math.random()-.5)*36,my-52);
      }
    }else if(it.y>H-24){items.splice(i,1);burst(it.x,H-24,"#fff",4);if(it.type!=="coal")combo=0}
  }
  parts.forEach(function(p){p.x+=p.vx*dt;p.y+=p.vy*dt;p.vy+=260*dt;p.l-=dt});parts=parts.filter(function(p){return p.l>0});
  texts.forEach(function(q){q.y-=(q.big?55:40)*dt;q.l-=dt*1.1});texts=texts.filter(function(q){return q.l>0});
  if(shake>0)shake-=dt;
}
function draw(){
  ctx.setTransform(dpr,0,0,dpr,0,0);ctx.drawImage(bg,0,0,W,H);
  if(mode==="play"&&logoImg.complete&&logoImg.naturalWidth){ctx.globalAlpha=.92;var lh=52,lw=lh*logoImg.naturalWidth/logoImg.naturalHeight;ctx.drawImage(logoImg,W/2-lw/2,64,lw,lh);ctx.globalAlpha=1}
  ctx.save();if(shake>0)ctx.translate((Math.random()-.5)*8,(Math.random()-.5)*8);
  ctx.fillStyle="rgba(255,255,255,.85)";
  flakes.forEach(function(f){ctx.beginPath();ctx.arc(f.x,f.y,f.r,0,7);ctx.fill()});
  items.forEach(drawItem);flyer(sax,sdir);human(sx);
  parts.forEach(function(p){ctx.globalAlpha=Math.max(0,p.l*1.6);ctx.fillStyle=p.col;ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,7);ctx.fill()});ctx.globalAlpha=1;
  ctx.textAlign="center";ctx.textBaseline="alphabetic";
  texts.forEach(function(q){
    ctx.globalAlpha=Math.max(0,Math.min(1,q.l));ctx.fillStyle=q.col;
    ctx.font=q.big?"34px system-ui,'Apple Color Emoji','Segoe UI Emoji','Noto Color Emoji',sans-serif":"800 19px system-ui,sans-serif";
    if(q.big){
      /* reaction emoji: extra bright glow for the first moment, then normal fade */
      var br=Math.max(0,Math.min(1,(q.l-.7)/.4));
      if(br>0){ctx.shadowColor="rgba(255,255,255,"+(.5+.5*br)+")";ctx.shadowBlur=10+16*br}
      ctx.fillText(q.s,q.x,q.y);
      ctx.shadowBlur=0;ctx.shadowColor="transparent";
      if(br>0){ctx.globalCompositeOperation="lighter";ctx.globalAlpha=.4*br;ctx.fillText(q.s,q.x,q.y);ctx.globalCompositeOperation="source-over"}
    }else ctx.fillText(q.s,q.x,q.y)});ctx.globalAlpha=1;
  if(mode==="play")hud();
  ctx.restore();
}
var last=performance.now();
function loop(now){var dt=Math.min(.05,(now-last)/1000);last=now;step(dt);draw();requestAnimationFrame(loop)}
requestAnimationFrame(loop);

/* ---------- input ---------- */
function move(e){var r=c.getBoundingClientRect();tx=Math.max(36,Math.min(W-36,(e.clientX-r.left)/r.width*W))}
var g0=null;
c.addEventListener("pointerdown",function(e){
  try{c.setPointerCapture(e.pointerId)}catch(_){}
  if(mode==="play")move(e);
  g0={x:e.clientX,y:e.clientY,t:performance.now(),done:false};
});
c.addEventListener("pointermove",function(e){
  if(mode==="play")move(e);
  if(g0&&!g0.done&&mode==="play"){
    var dy=e.clientY-g0.y,dx=e.clientX-g0.x;
    if(dy<-35&&Math.abs(dy)>Math.abs(dx)*.8){g0.done=true;jump()}
  }
});
function endG(e){
  if(g0&&!g0.done&&mode==="play"){
    var dx=e.clientX-g0.x,dy=e.clientY-g0.y;
    if(performance.now()-g0.t<260&&Math.abs(dx)<14&&Math.abs(dy)<14)jump();
  }
  g0=null;
}
c.addEventListener("pointerup",endG);
c.addEventListener("pointercancel",function(){g0=null});
addEventListener("keydown",function(e){
  if(e.key==="ArrowLeft"||e.key==="a"||e.key==="A")keys.l=1;
  if(e.key==="ArrowRight"||e.key==="d"||e.key==="D")keys.r=1;
  if(e.key==="ArrowUp"||e.key==="w"||e.key==="W"||e.key===" "){if(mode==="play"){jump();e.preventDefault()}}
  if(mode==="play"&&e.key.indexOf("Arrow")===0)e.preventDefault();
});
addEventListener("keyup",function(e){
  if(e.key==="ArrowLeft"||e.key==="a"||e.key==="A")keys.l=0;
  if(e.key==="ArrowRight"||e.key==="d"||e.key==="D")keys.r=0;
});
document.getElementById("again").addEventListener("click",function(){begin()});

/* ---------- intro: (optional voice mp3) -> 3-2-1 -> game ---------- */
var wish=document.getElementById("wish"),cd=document.getElementById("cd"),hint=document.getElementById("hint"),
    ask=document.getElementById("ask"),startP=document.getElementById("start"),nm=document.getElementById("nm");
var phase="ask",runId=0,introAt=0;
function showWish(){
  ask.hidden=true;startP.hidden=false;
  wish.textContent=owner?"Merry Christmas, "+owner+"! 🎄":"Merry Christmas! 🎄";
}
function countdown(n,id){
  if(id!==runId)return;
  cd.className="cd";cd.style.fontSize="";
  cd.textContent=n>0?n:"🎅";
  hint.textContent="🎮 Tap to start now";
  if(n>0)sfx("beep");
  autoT=setTimeout(function(){if(id!==runId)return;if(n>0)countdown(n-1,id);else begin()},850);
}
function runIntro(){
  phase="talk";introAt=Date.now();var id=++runId;
  showWish();
  if(VOICE_FILE&&!muted){
    cd.className="cd talk";cd.style.fontSize="";cd.textContent="🔊";
    hint.textContent="🔊 Listen to the wish… the game starts after it";
  }else{
    cd.className="cd";cd.textContent="🎅";hint.textContent="Get ready…";
  }
  speakWish(function(){if(id!==runId)return;countdown(3,id)});
}
function submitName(){
  var v=nm.value.trim().slice(0,20);
  if(!v){nm.focus();return}
  owner=v;runIntro();unlock();
}
document.getElementById("go").addEventListener("click",submitName);
nm.addEventListener("keydown",function(e){if(e.key==="Enter")submitName()});

function startTap(){
  if(mode!=="idle"||startP.hidden)return;
  if(phase==="talk"&&Date.now()-introAt>800){unlock().then(begin)}
}
startP.addEventListener("click",startTap);
addEventListener("keydown",function(e){if(!startP.hidden&&(e.key==="Enter"||e.key===" "))startTap()});

/* ---------- Challenge a friend: shares a score picture ---------- */
document.getElementById("share").addEventListener("click",function(){
  var url=location.href.split("#")[0].split("?")[0];
  var text=BRAND+"’s Santa Gift Catch! Can you beat me? 🎅🎁";
  var btn=this;
  var CW=800,CH=1200,cx=CW/2;

  var cv=document.createElement("canvas");cv.width=CW;cv.height=CH;
  var x=cv.getContext("2d");

  x.drawImage(bg,0,0,CW,CH);
  x.fillStyle="rgba(9,13,42,.80)";x.fillRect(0,0,CW,CH);
  x.strokeStyle="rgba(255,209,102,.9)";x.lineWidth=6;x.strokeRect(24,24,CW-48,CH-48);

  x.textAlign="center";x.textBaseline="alphabetic";
  var y=90;

  if(logoImg.complete&&logoImg.naturalWidth){
    var lh=170,lw=lh*logoImg.naturalWidth/logoImg.naturalHeight;
    if(lw>520){lw=520;lh=lw*logoImg.naturalHeight/logoImg.naturalWidth}
    x.drawImage(logoImg,cx-lw/2,y,lw,lh);
    y+=lh+60;
  }else{
    x.fillStyle="#ffd166";x.font="800 54px system-ui,sans-serif";x.fillText(BRAND,cx,y+50);
    y+=120;
  }

  x.fillStyle="#fff";x.font="800 58px system-ui,sans-serif";
  x.fillText((score>=25?"Fantastic, ":"Well played, ")+(owner||"Friend")+"!",cx,y);
  y+=60;
  x.fillStyle="#b9c2ee";x.font="500 30px system-ui,sans-serif";
  x.fillText("Santa’s Gift Catch 🎅",cx,y);

  y+=230;
  x.shadowColor="rgba(0,0,0,.4)";x.shadowOffsetY=8;
  x.fillStyle="#ffd166";x.font="800 260px system-ui,sans-serif";
  x.fillText(String(score),cx,y);
  x.shadowColor="transparent";x.shadowOffsetY=0;

  var badge=score>=45?"🥇 Gold Santa Helper":score>=25?"🥈 Silver Santa Helper":score>=10?"🥉 Bronze Santa Helper":"🎅 Santa’s Trainee";
  y+=90;
  x.fillStyle="#fff";x.font="700 46px system-ui,sans-serif";
  x.fillText(badge,cx,y);

  y+=65;
  x.fillStyle="#b9c2ee";x.font="500 30px system-ui,sans-serif";
  x.fillText("Best: "+best,cx,y);
  y+=48;
  x.fillText(new Date().toLocaleString(),cx,y);

  x.fillStyle="#fff";x.font="600 32px system-ui,sans-serif";
  x.fillText("Merry Christmas from "+BRAND+" 🎄",cx,CH-120);
  x.fillStyle="#ffd166";x.font="800 40px system-ui,sans-serif";
  x.fillText("Can you beat me?",cx,CH-65);

  function linkOnly(){
    if(navigator.share){navigator.share({title:BRAND,text:text,url:url}).catch(function(){})}
    else{
      try{navigator.clipboard.writeText(text+" "+url).then(function(){btn.textContent="Link copied ✓"})}
      catch(e){window.prompt("Copy this message:",text+" "+url)}
    }
  }
  try{
    cv.toBlob(function(blob){
      if(!blob){linkOnly();return}
      var file=new File([blob],"santa-score.png",{type:"image/png"});
      if(navigator.canShare&&navigator.canShare({files:[file]})){
        navigator.share({files:[file],text:text+" "+url}).catch(function(){});
      }else linkOnly();
    },"image/png");
  }catch(e){linkOnly()}
});
})();
</script>
</body>
</html>