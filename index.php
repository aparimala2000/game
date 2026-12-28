<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Santa’s Gift Catch – GCB Advertising</title>
  <style>
    :root {
      --bg: #0b1030;
      --panel: rgba(9, 13, 42, .86);
      --txt: #fff;
      --mut: #b9c2ee;
      --red: #e63946;
      --gold: #ffd166;
      box-sizing: border-box;
      padding-top: env(safe-area-inset-top, 0px);
      padding-bottom: env(safe-area-inset-bottom, 0px)
    }

    html {
      scroll-padding-top: env(safe-area-inset-top, 0px)
    }

    * {
      box-sizing: border-box
    }

    html,
    body {
      margin: 0;
      min-height: 100%
    }

    body {
      background: radial-gradient(ellipse at 50% 0, #1d2a66, #0b1030 70%);
      background-color: var(--bg);
      color: var(--txt);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 10px;
      min-height: 100vh
    }

    #logo {
      height: clamp(34px, 6vh, 52px);
      max-width: 55vw;
      object-fit: contain
    }

    #wrap {
      position: relative;
      width: min(100%, 440px, calc((100vh - 110px)*.6667));
      aspect-ratio: 2/3;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 18px 50px rgba(0, 0, 0, .55), 0 0 0 2px rgba(255, 255, 255, .08)
    }

    @supports (height:100dvh) {
      #wrap {
        width: min(100%, 440px, calc((100dvh - 110px)*.6667))
      }

      body {
        min-height: 100dvh
      }
    }

    canvas {
      display: block;
      width: 100%;
      height: 100%;
      touch-action: none;
      cursor: ew-resize
    }

    .panel {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      gap: 9px;
      padding: 18px 22px;
      text-align: center;
      background: var(--panel);
      overflow: auto;
      animation: in .5s ease
    }

    .panel::before,
    .panel::after {
      content: "";
      margin: auto
    }

    .panel[hidden] {
      display: none
    }

    @keyframes in {
      from {
        opacity: 0;
        transform: scale(.97)
      }

      to {
        opacity: 1;
        transform: none
      }
    }

    h2 {
      margin: 0;
      font-size: clamp(20px, 5.6vw, 28px);
      line-height: 1.15;
      text-transform: uppercase
    }

    .lead {
      margin: 0;
      color: var(--mut);
      font-size: 15px
    }

    label {
      font-size: 13px;
      color: var(--mut)
    }

    input {
      width: 100%;
      max-width: 260px;
      padding: 11px 14px;
      border-radius: 12px;
      border: 2px solid #3a4590;
      background: #121945;
      color: #fff;
      font-size: 17px;
      text-align: center
    }

    input:focus-visible {
      outline: 3px solid var(--gold);
      outline-offset: 2px
    }

    .how {
      list-style: none;
      margin: 2px 0;
      padding: 0;
      font-size: 14px;
      line-height: 1.7;
      color: #dfe4ff
    }

    .sm {
      margin: 0;
      font-size: 12.5px;
      color: var(--mut)
    }

    .btn {
      font: 700 17px system-ui, sans-serif;
      padding: 12px 30px;
      border-radius: 99px;
      border: 0;
      background: var(--red);
      color: #fff;
      cursor: pointer;
      box-shadow: 0 6px 0 #9b1d29;
      transition: transform .08s, box-shadow .08s
    }

    .btn:active {
      transform: translateY(4px);
      box-shadow: 0 2px 0 #9b1d29
    }

    .btn.alt {
      background: #2b3a8f;
      box-shadow: 0 6px 0 #1b2766
    }

    .btn.sm2 {
      font-size: 15px;
      padding: 10px 22px
    }

    .btn:disabled {
      opacity: .6;
      cursor: default
    }

    .btn:focus-visible {
      outline: 3px solid var(--gold);
      outline-offset: 3px
    }

    .big {
      font-size: clamp(54px, 16vw, 78px);
      font-weight: 800;
      color: var(--gold);
      line-height: 1;
      text-shadow: 0 4px 0 rgba(0, 0, 0, .35)
    }

    .row {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: center;
      margin-top: 4px
    }

    .snd {
      position: absolute;
      top: 44px;
      right: 8px;
      z-index: 3;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 0;
      background: rgba(255, 255, 255, .16);
      color: #fff;
      font-size: 18px;
      cursor: pointer
    }

    .snd:focus-visible {
      outline: 3px solid var(--gold);
      outline-offset: 2px
    }

    .tree {
      font-size: 56px;
      line-height: 1;
      animation: bob 1.6s ease-in-out infinite
    }

    @keyframes bob {
      50% {
        transform: translateY(-8px) scale(1.06)
      }
    }

    .cd {
      font-size: 44px;
      font-weight: 800;
      color: var(--gold);
      min-height: 52px;
      display: flex;
      align-items: center;
      justify-content: center
    }

    .cd.talk {
      animation: bob 1.2s ease-in-out infinite
    }

    #start {
      cursor: pointer
    }

    .plogo {
      display: block;
      height: clamp(90px, 17vh, 130px);
      max-width: 88%;
      object-fit: contain
    }

    .plogo.s {
      height: clamp(64px, 12vh, 96px)
    }

    .plogo[hidden] {
      display: none
    }

    .brand {
      color: var(--gold);
      font-weight: 700
    }

    .top10 {
      width: 100%;
      max-width: 300px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 7px;
      padding: 12px;
      border-radius: 16px;
      background: rgba(255, 209, 102, .12);
      border: 2px solid rgba(255, 209, 102, .7)
    }

    .top10[hidden] {
      display: none
    }

    .top10 b {
      color: var(--gold);
      font-size: 16px
    }

    .top10 .ok {
      color: #7be495;
      font-size: 14px;
      font-weight: 700
    }

    .panel {
      scrollbar-width: none
    }

    .panel::-webkit-scrollbar {
      display: none
    }

    #end {
      gap: 6px;
      padding: 12px 18px
    }

    #end .plogo.s {
      height: clamp(44px, 8vh, 64px)
    }

    #end .big {
      font-size: clamp(44px, 12vw, 60px)
    }

    #end.has10 .plogo {
      display: none
    }

    #end .row {
      gap: 8px;
      margin-top: 2px
    }

    #end .row .btn {
      padding: 10px 18px;
      font-size: 15px;
      box-shadow: 0 4px 0 #9b1d29
    }

    #end .row .btn.alt {
      box-shadow: 0 4px 0 #1b2766
    }

    .top10 {
      padding: 10px;
      gap: 6px
    }

    .top10 .sm:empty {
      display: none
    }

    #start {
      gap: 6px;
      padding: 12px 18px
    }

    #start .lead {
      font-size: 13px;
      line-height: 1.35
    }

    #start .how {
      font-size: 13.5px;
      line-height: 1.55;
      margin: 0
    }

    #start .plogo.s {
      height: clamp(44px, 8vh, 64px)
    }

    #start .cd {
      font-size: 36px;
      min-height: 42px
    }

    #end .lead {
      font-size: 13px;
      line-height: 1.35
    }

    #end .xmas {
      font-size: 14px;
      color: #fff;
      margin: 0
    }

    .top10 b {
      text-transform: uppercase;
      letter-spacing: .2px
    }

    @media (prefers-reduced-motion:reduce) {

      .panel,
      .tree,
      .cd.talk {
        animation: none
      }
    }
  </style>
</head>

<body>

  <div id="wrap">
    <canvas id="c" aria-label="Santa’s Gift Catch game"></canvas>
    <button class="snd" id="snd" type="button" aria-label="Sound on or off">🔊</button>

    <div class="panel" id="ask">
      <img class="plogo" alt="" hidden>
      <h2>Merry Christmas! 🎄</h2>
      <p class="lead"><span class="brand brandName"></span> wishes you a season filled with joy, love and laughter!<br>Ready to catch some Christmas magic?<br>Type your name, hit START and collect the wishes we’ve sent your way!</p>
      <input id="nm" maxlength="20" autocomplete="given-name" placeholder="Type your name" aria-label="Your name">
      <button class="btn" id="go" type="button">Start 🎅</button>
      <p class="sm">🔊 Turn on your sound for the full festive fun!</p>
    </div>

    <div class="panel" id="start" hidden>
      <img class="plogo s" alt="" hidden>
      <h2 id="wish">Merry Christmas!</h2>
      <p class="lead">We’ve got a sleigh full of wishes just for you!</p>
      <p class="lead">Help Santa collect them all. The more you catch, the more wishes you win!</p>
      <ul class="how">
        <li>🎁 <b>Gift Box</b> – +1 point</li>
        <li><svg width="14" height="18" viewBox="0 0 14 18" aria-hidden="true" style="vertical-align:-3px">
            <path d="M3.5 17V6a3.6 3.6 0 1 1 7.2 0" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" />
            <path d="M3.5 17V6a3.6 3.6 0 1 1 7.2 0" fill="none" stroke="#e63946" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2.4 2.8" />
          </svg> <b>Candy Cane</b> – +2 points</li>
        <li>⭐ <b>Star</b> – +5 points &amp; 2 extra seconds</li>
        <li>🚫 <b>Ban Symbol</b> – Lose a life!</li>
      </ul>
      <p class="lead">Catch as many wishes as you can before time runs out!</p>
      <p class="lead"><b class="brand">BONUS:</b> The top 10 wish collectors win a special Christmas Gift Hamper from Team GCB Advertising!</p>
      <p class="lead"><b>Ready? Let the festive fun begin!</b></p>
      <p class="sm">Slide to run. Tap or swipe up to jump (+1 extra in the air).<br>Keys: ← → run, ↑ or Space jump. You get 30 seconds.</p>
      <div class="cd" id="cd" aria-live="polite">🎅</div>
      <p class="sm" id="hint">Get ready…</p>
    </div>

    <div class="panel" id="end" hidden>
      <img class="plogo s" alt="" hidden>
      <h2 id="eh"></h2>
      <div class="big" id="es">0</div>
      <p class="lead" id="eb"></p>
      <p class="xmas"><b>Merry Christmas &amp; a Happy New Year! 🎄</b></p>
      <p class="sm" id="em"></p>
      <p class="sm" id="tp"></p>
      <div class="row">
        <button class="btn" id="again" type="button">Play Again. Beat Your Score.</button>
        <button class="btn alt" id="share" type="button">Challenge a Friend!</button>
      </div>

      <div class="top10" id="t10" hidden>
        <b id="t10h">Want to win a Christmas Hamper? 🎁</b>
        <p class="sm" id="t10s">Enter your mobile number below. If your score makes it to the Top 10, an exciting Gift Hamper from Team GCB Advertising could be yours!</p>
        <input id="ph" type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="10" autocomplete="tel" placeholder="10-digit mobile number" aria-label="Mobile number">
        <button class="btn sm2" id="phgo" type="button">Send my number 🎁</button>
        <p class="sm" id="phm" aria-live="polite"></p>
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
    var BG_IMAGE = "bg.jpeg";
    var VOICE_FILE = "wish.mpeg";
    var API = "";
    var TOP_N = 10;
    var BRAND = "GCB Advertising";
    var RUN_KEY_SPEED = 750;
    var RUN_FOLLOW = 32;
    var JUMP_POWER = 820;
    var GRAVITY = 2400;
    var AIR_BONUS = 1;
    var SANTA_SPEED = 110;
    var SANTA_SPEEDUP = 2;
    var FALL_SPEED = 120;
    var VOICE_MAX = 14000;

    (function() {
      "use strict";
      var W = 400,
        H = 600,
        GAME = 30,
        B = H - 22,
        MOUTH = B - 156;
      var FLY_Y = 178;

      function flyY() {
        return FLY_Y + Math.sin(wph * .35) * 8
      }
      var c = document.getElementById("c"),
        ctx = c.getContext("2d");
      var dpr = Math.min(1.5, window.devicePixelRatio || 1);
      c.width = W * dpr;
      c.height = H * dpr;

      /* logo + brand name */
      document.querySelectorAll(".brandName").forEach(function(e) {
        e.textContent = BRAND
      });
      var logoImg = new Image();
      document.querySelectorAll(".plogo").forEach(function(im) {
        im.alt = BRAND;
        if (LOGO) {
          im.onload = function() {
            im.hidden = false
          };
          im.onerror = function() {
            im.hidden = true
          };
          im.src = LOGO
        }
      });
      if (LOGO) logoImg.src = LOGO;
      var owner = "";

      /* ---------- backend tracking (clicks, plays, scores, phone) ---------- */
      var VID = (function() {
        try {
          var v = localStorage.getItem("gcbVid");
          if (!v) {
            v = (self.crypto && crypto.randomUUID) ? crypto.randomUUID() : String(Date.now()) + Math.random().toString(16).slice(2);
            localStorage.setItem("gcbVid", v)
          }
          return v
        } catch (e) {
          return "anon"
        }
      })();
      var play = null,
        lastPlay = null,
        gameNo = 0,
        finishP = null;

      function post(p, d) {
        var ac = window.AbortController ? new AbortController() : null,
          tm = ac ? setTimeout(function() {
            ac.abort()
          }, 10000) : 0;
        return fetch(API + p, {
            method: "POST",
            headers: {
              "Content-Type": "application/json"
            },
            body: JSON.stringify(d),
            keepalive: true,
            signal: ac ? ac.signal : undefined
          })
          .then(function(r) {
            clearTimeout(tm);
            return r.json()
          }).catch(function() {
            clearTimeout(tm);
            return null
          })
      }
      post("track.php", {
        vid: VID
      });

      function startPlay() {
        play = null;
        post("start.php", {
          vid: VID,
          name: name
        }).then(function(r) {
          if (r && r.play_id) play = r
        })
      }
      /* finish.php should answer: {top:{player_name,score}, rank:<number>}  (rank = this play's position in the list) */
      function finishPlay() {
        if (!play) return;
        var p = play,
          g = gameNo;
        play = null;
        lastPlay = p;
        if (score > 0) showTop10();
        finishP = post("finish.php", {
          play_id: p.play_id,
          token: p.token,
          score: score
        }).then(function(r) {
          if (!r || g !== gameNo) return;
          if (r.top) document.getElementById("tp").textContent = "👑 Top player: " + r.top.player_name + " — " + r.top.score;
        });
      }

      function showTop10() {
        var box = document.getElementById("t10");
        document.getElementById("t10h").textContent = "Want to win a Christmas Hamper? 🎁";
        document.getElementById("t10s").textContent = "Enter your mobile number below. If your score makes it to the Top " + TOP_N + ", an exciting Gift Hamper from Team GCB Advertising could be yours!";
        document.getElementById("phm").textContent = "";
        document.getElementById("phm").className = "sm";
        document.getElementById("ph").hidden = false;
        var b = document.getElementById("phgo");
        b.hidden = false;
        b.disabled = false;
        box.hidden = false;
        document.getElementById("end").classList.add("has10");
      }

      function cleanPhone(v) {
        var d = String(v).replace(/\D/g, "");
        if (d.length > 10 && d.indexOf("91") === 0) d = d.slice(2);
        if (d.length === 11 && d.charAt(0) === "0") d = d.slice(1);
        return /^[6-9]\d{9}$/.test(d) ? d : "";
      }
      /* waits for the score to be saved first; if the server still says "not_finished", saves the score again and retries once */
      function sendContact(ph, retried) {
        return post("contact.php", {
          play_id: lastPlay.play_id,
          token: lastPlay.token,
          phone: ph,
          name: name,
          score: score
        }).then(function(r) {
          if (r && r.ok) return r;
          if (!retried && r && r.why === "not_finished" && lastPlay)
            return post("finish.php", {
              play_id: lastPlay.play_id,
              token: lastPlay.token,
              score: score
            }).then(function() {
              return sendContact(ph, true)
            });
          return r;
        });
      }

      function sendPhone() {
        var inp = document.getElementById("ph"),
          msg = document.getElementById("phm"),
          btn = document.getElementById("phgo");
        var ph = cleanPhone(inp.value);
        if (!ph) {
          msg.className = "sm";
          msg.textContent = "Please type a valid 10-digit mobile number.";
          inp.focus();
          return
        }
        if (!lastPlay) {
          msg.textContent = "Sorry, please try again.";
          return
        }
        btn.disabled = true;
        msg.className = "sm";
        msg.textContent = "Sending…";
        Promise.race([finishP || Promise.resolve(), new Promise(function(r) {
          setTimeout(r, 6000)
        })]).then(function() {
          return sendContact(ph, false)
        }).then(function(r) {
          if (r && r.ok) {
            inp.hidden = true;
            btn.hidden = true;
            document.getElementById("t10s").textContent = "";
            msg.className = "ok";
            msg.textContent = "✅ Thank you, " + name + "! We will contact you soon.";
          } else {
            btn.disabled = false;
            msg.className = "sm";
            msg.textContent = "Could not send. Please try again. (" + (r ? (r.why || "error") : "no answer from contact.php") + ")"
          }
        });
      }
      document.getElementById("phgo").addEventListener("click", sendPhone);
      document.getElementById("ph").addEventListener("keydown", function(e) {
        e.stopPropagation();
        if (e.key === "Enter") sendPhone()
      });
      document.getElementById("ph").addEventListener("input", function() {
        var d = this.value.replace(/\D/g, "");
        if (d.length > 10 && d.indexOf("91") === 0) d = d.slice(2);
        if (d.length > 10 && d.charAt(0) === "0") d = d.slice(1);
        this.value = d.slice(0, 10);
      });

      /* ---------- static background ---------- */
      var bg = document.createElement("canvas");
      bg.width = W * dpr;
      bg.height = H * dpr;
      (function() {
        var b = bg.getContext("2d");
        b.scale(dpr, dpr);
        var g = b.createLinearGradient(0, 0, 0, H);
        g.addColorStop(0, "#060a22");
        g.addColorStop(.55, "#1a2455");
        g.addColorStop(1, "#3f4c8a");
        b.fillStyle = g;
        b.fillRect(0, 0, W, H);
        var s = 7;

        function rnd() {
          s = (s * 9301 + 49297) % 233280;
          return s / 233280
        }
        b.fillStyle = "#fff";
        for (var i = 0; i < 80; i++) {
          b.globalAlpha = .25 + rnd() * .75;
          var z = .8 + rnd() * 1.6;
          b.fillRect(rnd() * W, rnd() * 340, z, z)
        }
        b.globalAlpha = 1;
        var mg = b.createRadialGradient(325, 92, 10, 325, 92, 85);
        mg.addColorStop(0, "rgba(255,246,214,.55)");
        mg.addColorStop(1, "rgba(255,246,214,0)");
        b.fillStyle = mg;
        b.fillRect(235, 2, 180, 180);
        b.fillStyle = "#fff6d6";
        b.beginPath();
        b.arc(325, 92, 27, 0, 7);
        b.fill();
        b.fillStyle = "rgba(200,190,150,.35)";
        [
          [316, 84, 5],
          [334, 98, 4],
          [322, 102, 3]
        ].forEach(function(q) {
          b.beginPath();
          b.arc(q[0], q[1], q[2], 0, 7);
          b.fill()
        });
        b.fillStyle = "#222d68";
        b.beginPath();
        b.moveTo(0, 470);
        b.bezierCurveTo(90, 430, 170, 480, 250, 455);
        b.bezierCurveTo(320, 435, 370, 470, 400, 450);
        b.lineTo(400, 600);
        b.lineTo(0, 600);
        b.fill();

        function pine(x, y, h, w) {
          b.fillStyle = "#12331f";
          for (var k = 0; k < 3; k++) {
            var yy = y - k * h * .28;
            b.beginPath();
            b.moveTo(x, yy - h * .42);
            b.lineTo(x + w * (1 - k * .22), yy);
            b.lineTo(x - w * (1 - k * .22), yy);
            b.fill();
          }
          b.fillStyle = "rgba(255,255,255,.75)";
          b.beginPath();
          b.moveTo(x, y - h * 1.26);
          b.lineTo(x + w * .3, y - h * 1.0);
          b.lineTo(x - w * .3, y - h * 1.0);
          b.fill();
        }

        function house(x, y, w, h, col) {
          b.fillStyle = col;
          b.fillRect(x, y - h, w, h);
          b.fillStyle = "#f2f5ff";
          b.beginPath();
          b.moveTo(x - 5, y - h);
          b.lineTo(x + w / 2, y - h - w * .38);
          b.lineTo(x + w + 5, y - h);
          b.closePath();
          b.fill();
          b.fillStyle = "#ffd36b";
          b.fillRect(x + w * .14, y - h * .7, w * .22, h * .28);
          b.fillRect(x + w * .64, y - h * .7, w * .22, h * .28);
          b.fillStyle = "rgba(255,211,107,.18)";
          b.beginPath();
          b.arc(x + w * .25, y - h * .56, 16, 0, 7);
          b.arc(x + w * .75, y - h * .56, 16, 0, 7);
          b.fill();
          b.fillStyle = "#4a2a17";
          b.fillRect(x + w * .42, y - h * .46, w * .16, h * .46);
        }
        pine(18, 520, 70, 22);
        pine(382, 525, 80, 24);
        pine(150, 515, 50, 16);
        house(40, 540, 56, 38, "#8c3b3b");
        house(300, 538, 60, 40, "#3b6a8c");
        house(120, 534, 46, 30, "#8c6a3b");
        house(232, 536, 50, 34, "#4f7a4f");
        var sg = b.createLinearGradient(0, 540, 0, 600);
        sg.addColorStop(0, "#eef3ff");
        sg.addColorStop(1, "#b9c6ee");
        b.fillStyle = sg;
        b.beginPath();
        b.moveTo(0, 565);
        b.bezierCurveTo(100, 548, 200, 572, 300, 556);
        b.bezierCurveTo(350, 548, 380, 556, 400, 552);
        b.lineTo(400, 600);
        b.lineTo(0, 600);
        b.fill();
      })();
      /* your own background picture replaces the drawn scene (covers the whole game area) */
      if (BG_IMAGE) {
        var bi = new Image();
        bi.onload = function() {
          var b = bg.getContext("2d");
          b.setTransform(dpr, 0, 0, dpr, 0, 0);
          var s = Math.max(W / bi.width, H / bi.height),
            w = bi.width * s,
            h = bi.height * s;
          b.drawImage(bi, (W - w) / 2, (H - h) / 2, w, h);
          var g = b.createLinearGradient(0, 0, 0, H);
          g.addColorStop(0, "rgba(6,10,34,.45)");
          g.addColorStop(1, "rgba(6,10,34,.15)");
          b.fillStyle = g;
          b.fillRect(0, 0, W, H)
        };
        bi.onerror = function() {};
        bi.src = BG_IMAGE
      }

      /* ---------- sound (made inside the browser) ---------- */
      var AC = null,
        master = null,
        muted = false,
        autoT = null;
      try {
        var AX = window.AudioContext || window.webkitAudioContext;
        AC = new AX();
        master = AC.createGain();
        master.gain.value = .5;
        master.connect(AC.destination)
      } catch (e) {
        AC = null
      }

      function unlock() {
        if (!AC || AC.state === "running") return Promise.resolve();
        var p;
        try {
          p = AC.resume()
        } catch (e) {
          return Promise.resolve()
        }
        return Promise.race([Promise.resolve(p).catch(function() {}), new Promise(function(r) {
          setTimeout(r, 300)
        })]);
      }
      ["pointerup", "touchend", "click", "keydown"].forEach(function(ev) {
        addEventListener(ev, unlock, true)
      });

      function tone(f, d, type, vol, delay, to) {
        if (!AC || muted || AC.state !== "running") return;
        var t0 = AC.currentTime + (delay || 0),
          o = AC.createOscillator(),
          g = AC.createGain();
        o.type = type || "sine";
        o.frequency.setValueAtTime(f, t0);
        if (to) o.frequency.exponentialRampToValueAtTime(to, t0 + d);
        g.gain.setValueAtTime(.0001, t0);
        g.gain.exponentialRampToValueAtTime(vol || .25, t0 + .012);
        g.gain.exponentialRampToValueAtTime(.0001, t0 + d);
        o.connect(g);
        g.connect(master);
        o.start(t0);
        o.stop(t0 + d + .05);
      }
      var SCALE = [523, 587, 659, 784, 880, 1047, 1175, 1319];

      function sfx(k) {
        try {
          if (k === "gift") {
            var f = SCALE[(Math.max(1, combo) - 1) % 8];
            tone(f, .2, "triangle", .28);
            tone(f * 2, .14, "sine", .1, .02)
          } else if (k === "candy") {
            tone(988, .1, "square", .1);
            tone(1319, .2, "triangle", .2, .08)
          } else if (k === "star") {
            [659, 784, 988, 1319, 1568].forEach(function(f, i) {
              tone(f, .2, "sine", .22, i * .07)
            })
          } else if (k === "coal") {
            tone(200, .4, "sawtooth", .25, 0, 55);
            tone(110, .35, "square", .12, 0, 50)
          } else if (k === "tick") {
            tone(1200, .05, "square", .07)
          } else if (k === "beep") {
            tone(660, .14, "sine", .2)
          } else if (k === "go") {
            [523, 659, 784, 1047].forEach(function(f, i) {
              tone(f, .18, "triangle", .22, i * .09)
            })
          } else if (k === "win") {
            [523, 659, 784, 1047, 784, 1047, 1319].forEach(function(f, i) {
              tone(f, i === 6 ? .5 : .16, "triangle", .25, i * .13)
            })
          } else if (k === "lose") {
            [392, 349, 311, 262].forEach(function(f, i) {
              tone(f, .22, "triangle", .2, i * .16)
            })
          } else if (k === "jump") {
            tone(320, .2, "sine", .22, 0, 780)
          } else if (k === "land") {
            tone(150, .09, "triangle", .16, 0, 90)
          } else if (k === "drop") {
            tone(900, .08, "sine", .07, 0, 600)
          }
        } catch (e) {}
      }
      var sndBtn = document.getElementById("snd");
      try {
        muted = localStorage.getItem("santaMute") === "1"
      } catch (e) {}

      function paintSnd() {
        sndBtn.textContent = muted ? "🔇" : "🔊"
      }
      sndBtn.addEventListener("click", function(e) {
        e.stopPropagation();
        muted = !muted;
        try {
          localStorage.setItem("santaMute", muted ? "1" : "0")
        } catch (_) {}
        paintSnd();
        if (!muted) unlock()
      });
      paintSnd();

      /* ---------- voice wish: ONLY plays your mp3 (VOICE_FILE). No file = no voice, game goes to 3-2-1 ---------- */
      var talkTimers = [],
        wishAudio = null;

      function clearTalk() {
        talkTimers.forEach(clearTimeout);
        talkTimers = []
      }

      function stopSpeech() {
        clearTalk();
        try {
          if (wishAudio) {
            wishAudio.pause();
            wishAudio = null
          }
        } catch (e) {}
      }

      function speakWish(done) {
        if (!VOICE_FILE || muted) {
          done();
          return
        }
        var fired = false;

        function fin() {
          if (fired) return;
          fired = true;
          clearTalk();
          done()
        }
        try {
          wishAudio = new Audio(VOICE_FILE);
          wishAudio.onended = fin;
          wishAudio.onerror = fin;
          var startT = setTimeout(fin, 4000);
          talkTimers.push(startT);
          wishAudio.onplaying = function() {
            clearTimeout(startT)
          };
          var p = wishAudio.play();
          if (p && p.catch) p.catch(fin);
          talkTimers.push(setTimeout(fin, VOICE_MAX));
        } catch (e) {
          fin()
        }
      }

      var mode = "idle",
        t = GAME,
        score = 0,
        lives = 3,
        combo = 0,
        elapsed = 0,
        spawnT = .6,
        shake = 0,
        sx = W / 2,
        tx = W / 2,
        best = 0,
        name = "Friend";
      var items = [],
        parts = [],
        texts = [],
        flakes = [],
        keys = {
          l: 0,
          r: 0
        };
      var vel = 0,
        runPhase = 0,
        jy = 0,
        jv = 0;
      var sax = W / 2,
        sdir = 1,
        wph = 0;
      try {
        best = parseInt(localStorage.getItem("santaBest") || "0", 10) || 0
      } catch (e) {}
      for (var i = 0; i < 70; i++) flakes.push({
        x: Math.random() * W,
        y: Math.random() * H,
        r: .8 + Math.random() * 2.2,
        v: 18 + Math.random() * 40,
        p: Math.random() * 6
      });
      var COLS = ["#e63946", "#2a9d8f", "#f4a261", "#4361ee", "#9b5de5", "#06d6a0"];
      var WISHES = [
          ["LOVE", "💗"],
          ["JOY", "🎉"],
          ["HOPE", "✨"],
          ["HAPPINESS", "😊"],
          ["PROSPERITY", "💰"],
          ["GOOD HEALTH", "🌿"],
          ["PEACE", "🕊️"],
          ["SUCCESS", "🌟"],
          ["LAUGHTER", "😆"],
          ["ABUNDANCE", "🎁"],
          ["GOOD FORTUNE", "🍀"],
          ["CHEER", "🎄"]
        ],
        wishN = 0;
      var REACT = ["👍", "🙌", "❤️", "🫶"],
        reactN = 0;

      function rr(x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
        ctx.fill();
      }

      function burst(x, y, col, n) {
        for (var i = 0; i < n; i++) {
          var a = Math.random() * 6.28,
            v = 40 + Math.random() * 120;
          parts.push({
            x: x,
            y: y,
            vx: Math.cos(a) * v,
            vy: Math.sin(a) * v - 40,
            l: .6 + Math.random() * .4,
            col: col,
            r: 1.5 + Math.random() * 2.5
          })
        }
      }

      function say(x, y, s, col) {
        texts.push({
          x: x,
          y: y,
          s: s,
          col: col,
          l: 1
        })
      }
      /* reaction icon (thumbs up / hi-five / heart / heart hands) pops out of the caught gift */
      function react(x, y) {
        var e = (combo > 0 && combo % 5 === 0) ? "🙌" : REACT[reactN++ % REACT.length];
        texts.push({
          x: x,
          y: y,
          s: e,
          col: "#fff",
          l: 1.1,
          big: true
        });
      }
      /* wish word + its icon (LOVE ❤️, JOY 🎉, HOPE ✨ ...) shown above the reaction icon */
      function wishUp(x, y) {
        var w = WISHES[wishN++ % WISHES.length];
        texts.push({
          x: Math.max(95, Math.min(W - 95, x)),
          y: y,
          s: w[0] + " " + w[1],
          l: 1.3,
          wish: true
        })
      }

      function spawn() {
        var r = Math.random(),
          type = r < .62 ? "gift" : r < .8 ? "coal" : r < .92 ? "candy" : "star";
        var dx = sax - sdir * 21,
          dy = flyY() - 12;
        items.push({
          type: type,
          x: dx,
          y: dy,
          vy: FALL_SPEED + elapsed * 3 + Math.random() * 50,
          rot: Math.random() * 6,
          vr: (Math.random() - .5) * 3,
          ph: Math.random() * 6,
          col: COLS[(Math.random() * COLS.length) | 0]
        });
        burst(dx, dy, "#fff", 3);
        sfx("drop");
      }

      function jump() {
        if (mode !== "play" || jy > 0 || jv > 0) return;
        jv = JUMP_POWER;
        sfx("jump");
        burst(sx, B, "#fff", 6);
      }

      /* ---------- drawing ---------- */
      function drawItem(it) {
        ctx.save();
        ctx.translate(it.x, it.y);
        ctx.rotate(it.type === "star" ? it.rot : Math.sin(it.rot) * .5);
        if (it.type === "gift") {
          ctx.fillStyle = "rgba(0,0,0,.18)";
          rr(-12, -11, 26, 26, 3);
          ctx.fillStyle = it.col;
          rr(-13, -13, 26, 26, 3);
          ctx.fillStyle = "rgba(255,255,255,.22)";
          ctx.fillRect(-13, -13, 26, 6);
          ctx.fillStyle = "#ffe27a";
          ctx.fillRect(-3, -13, 6, 26);
          ctx.fillRect(-13, -3, 26, 6);
          ctx.beginPath();
          ctx.ellipse(-5, -16, 5, 3.5, -.5, 0, 7);
          ctx.ellipse(5, -16, 5, 3.5, .5, 0, 7);
          ctx.fill();
        } else if (it.type === "coal") {
          ctx.fillStyle = "rgba(255,60,40,.3)";
          ctx.beginPath();
          ctx.arc(0, 0, 20, 0, 7);
          ctx.fill();
          ctx.fillStyle = "rgba(255,255,255,.92)";
          ctx.beginPath();
          ctx.arc(0, 0, 13, 0, 7);
          ctx.fill();
          ctx.strokeStyle = "#e01e2d";
          ctx.lineWidth = 5;
          ctx.lineCap = "round";
          ctx.beginPath();
          ctx.arc(0, 0, 12, 0, 7);
          ctx.stroke();
          ctx.beginPath();
          ctx.moveTo(-8.5, -8.5);
          ctx.lineTo(8.5, 8.5);
          ctx.stroke();
        } else if (it.type === "candy") {
          ctx.lineCap = "round";
          ctx.lineWidth = 7;
          ctx.strokeStyle = "#fff";
          ctx.beginPath();
          ctx.moveTo(-4, 14);
          ctx.lineTo(-4, -5);
          ctx.arc(2, -5, 6, Math.PI, 0);
          ctx.stroke();
          ctx.setLineDash([4, 5]);
          ctx.strokeStyle = "#e63946";
          ctx.stroke();
          ctx.setLineDash([]);
        } else {
          ctx.fillStyle = "rgba(255,220,100,.3)";
          ctx.beginPath();
          ctx.arc(0, 0, 22, 0, 7);
          ctx.fill();
          ctx.fillStyle = "#ffd166";
          ctx.strokeStyle = "#ffb703";
          ctx.lineWidth = 2;
          ctx.beginPath();
          for (var i = 0; i < 10; i++) {
            var a = -1.5708 + i * .6283,
              r = i % 2 ? 6 : 15;
            ctx.lineTo(Math.cos(a) * r, Math.sin(a) * r)
          }
          ctx.closePath();
          ctx.fill();
          ctx.stroke();
        }
        ctx.restore();
      }

      function flyer(x, dir) {
        var g = wph;
        ctx.save();
        ctx.translate(x, flyY());
        ctx.rotate(Math.cos(wph * .35) * .05 * dir);
        ctx.scale(dir * .55, .55);
        ctx.lineCap = "round";
        ctx.lineJoin = "round";
        ctx.strokeStyle = "#ffd166";
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(28, -26);
        ctx.lineTo(52, -30);
        ctx.stroke();
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(30, -50);
        ctx.quadraticCurveTo(52, -52, 86, -46);
        ctx.stroke();
        ctx.strokeStyle = "#6b4423";
        ctx.lineWidth = 5;
        [
          [62, 0],
          [69, 1.6],
          [88, .8],
          [95, 2.4]
        ].forEach(function(l) {
          var a = g + l[1],
            fx = l[0] + Math.sin(a) * 9,
            fy = -6 - Math.max(0, Math.cos(a)) * 6;
          ctx.beginPath();
          ctx.moveTo(l[0], -22);
          ctx.lineTo(fx, fy);
          ctx.stroke();
        });
        ctx.fillStyle = "#8b5a2b";
        ctx.beginPath();
        ctx.ellipse(78, -32, 27, 14, 0, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#b98a58";
        ctx.beginPath();
        ctx.ellipse(78, -27, 20, 7, 0, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#fff";
        ctx.beginPath();
        ctx.arc(51, -36, 5, 0, 7);
        ctx.fill();
        ctx.strokeStyle = "#e63946";
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(88, -44);
        ctx.lineTo(88, -20);
        ctx.stroke();
        ctx.fillStyle = "#ffd166";
        ctx.beginPath();
        ctx.arc(88, -22, 3, 0, 7);
        ctx.fill();
        ctx.strokeStyle = "#8b5a2b";
        ctx.lineWidth = 11;
        ctx.beginPath();
        ctx.moveTo(94, -38);
        ctx.lineTo(104, -50);
        ctx.stroke();
        ctx.fillStyle = "#8b5a2b";
        ctx.beginPath();
        ctx.arc(108, -54, 9, 0, 7);
        ctx.fill();
        ctx.beginPath();
        ctx.ellipse(101, -62, 3, 6, -.5, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#6b4423";
        ctx.beginPath();
        ctx.ellipse(116, -51, 7, 5.5, .2, 0, 7);
        ctx.fill();
        ctx.fillStyle = "rgba(255,60,60,.35)";
        ctx.beginPath();
        ctx.arc(122, -51, 8, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#ff2b2b";
        ctx.beginPath();
        ctx.arc(122, -51, 3.6, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#111";
        ctx.beginPath();
        ctx.arc(110, -57, 1.6, 0, 7);
        ctx.fill();
        ctx.strokeStyle = "#e3d3aa";
        ctx.lineWidth = 2.5;
        ctx.beginPath();
        ctx.moveTo(104, -61);
        ctx.lineTo(100, -79);
        ctx.moveTo(101, -72);
        ctx.lineTo(93, -77);
        ctx.moveTo(110, -62);
        ctx.lineTo(114, -80);
        ctx.moveTo(113, -73);
        ctx.lineTo(120, -77);
        ctx.stroke();
        ctx.strokeStyle = "#ffd166";
        ctx.lineWidth = 3.5;
        ctx.beginPath();
        ctx.moveTo(-54, -6);
        ctx.lineTo(26, -6);
        ctx.quadraticCurveTo(42, -6, 38, -22);
        ctx.stroke();
        ctx.lineWidth = 2.5;
        ctx.beginPath();
        ctx.moveTo(-30, -12);
        ctx.lineTo(-30, -6);
        ctx.moveTo(8, -12);
        ctx.lineTo(8, -6);
        ctx.stroke();
        ctx.fillStyle = "#c1121f";
        ctx.beginPath();
        ctx.moveTo(-52, -42);
        ctx.lineTo(28, -42);
        ctx.quadraticCurveTo(38, -20, 24, -12);
        ctx.lineTo(-44, -12);
        ctx.quadraticCurveTo(-56, -22, -52, -42);
        ctx.closePath();
        ctx.fill();
        ctx.fillStyle = "#ffd166";
        ctx.fillRect(-52, -44, 80, 4);
        ctx.fillStyle = "rgba(255,255,255,.14)";
        ctx.fillRect(-46, -34, 64, 4);
        ctx.fillStyle = "#e63946";
        ctx.fillRect(-50, -66, 11, 11);
        ctx.fillStyle = "#4361ee";
        ctx.fillRect(-37, -64, 10, 10);
        ctx.fillStyle = "#2a9d8f";
        ctx.fillRect(-44, -74, 9, 9);
        ctx.fillStyle = "#8b5a2b";
        ctx.beginPath();
        ctx.ellipse(-38, -52, 17, 19, -.25, 0, 7);
        ctx.fill();
        ctx.fillStyle = "rgba(255,255,255,.12)";
        ctx.beginPath();
        ctx.ellipse(-43, -56, 5, 9, -.25, 0, 7);
        ctx.fill();
        ctx.strokeStyle = "#ffd166";
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(-46, -66);
        ctx.lineTo(-30, -65);
        ctx.stroke();
        ctx.fillStyle = "#d62828";
        rr(-14, -78, 30, 38, 11);
        ctx.fillStyle = "#fff";
        rr(-15, -46, 32, 6, 3);
        ctx.fillStyle = "#111";
        ctx.fillRect(-14, -62, 30, 6);
        ctx.fillStyle = "#ffd166";
        ctx.fillRect(-3, -63, 8, 8);
        ctx.strokeStyle = "#d62828";
        ctx.lineWidth = 7;
        ctx.beginPath();
        ctx.moveTo(12, -68);
        ctx.lineTo(30, -52);
        ctx.stroke();
        ctx.fillStyle = "#fff";
        ctx.beginPath();
        ctx.arc(31, -51, 4.5, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#fff";
        ctx.beginPath();
        ctx.ellipse(1, -76, 10, 9, 0, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#ffd7b5";
        ctx.beginPath();
        ctx.arc(1, -82, 7.5, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#222";
        ctx.beginPath();
        ctx.arc(-1.5, -83.5, 1.1, 0, 7);
        ctx.arc(4.5, -83.5, 1.1, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#f4a09a";
        ctx.beginPath();
        ctx.arc(1.5, -81, 1.8, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#fff";
        ctx.beginPath();
        ctx.ellipse(1.5, -78, 5, 2.2, 0, 0, 7);
        ctx.fill();
        ctx.fillStyle = "#d62828";
        ctx.beginPath();
        ctx.moveTo(-6, -88);
        ctx.quadraticCurveTo(0, -108, 13, -102);
        ctx.lineTo(9, -88);
        ctx.closePath();
        ctx.fill();
        ctx.fillStyle = "#fff";
        rr(-7, -91, 19, 5, 2.5);
        ctx.beginPath();
        ctx.arc(13, -102, 4, 0, 7);
        ctx.fill();
        ctx.restore();
      }

      function sack() {
        ctx.fillStyle = "#c1121f";
        ctx.beginPath();
        ctx.moveTo(-37, -154);
        ctx.bezierCurveTo(-54, -138, -42, -122, -27, -116);
        ctx.quadraticCurveTo(0, -109, 27, -116);
        ctx.bezierCurveTo(42, -122, 54, -138, 37, -154);
        ctx.closePath();
        ctx.fill();
        ctx.fillStyle = "rgba(255,255,255,.14)";
        ctx.beginPath();
        ctx.ellipse(-22, -136, 8, 16, .35, 0, 7);
        ctx.fill();
        ctx.fillStyle = "rgba(90,0,10,.22)";
        ctx.beginPath();
        ctx.ellipse(26, -130, 9, 18, -.3, 0, 7);
        ctx.fill();
        ctx.strokeStyle = "rgba(90,0,10,.35)";
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(-12, -146);
        ctx.quadraticCurveTo(-16, -132, -10, -119)
