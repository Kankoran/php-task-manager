<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/auth.php';
require_login();
?>
<!doctype html>
<html lang="hr">
<head>
  <meta charset="utf-8">
  <title>Snake</title>
  <link rel="stylesheet" href="/php-task-manager/public/style.css">
  <style>
    canvas { background: #111; border-radius: 12px; }
    .hud { display:flex; gap:12px; align-items:center; justify-content:space-between; }
    .kbd { font-family: monospace; }
  </style>
</head>
<body class="container">
  <header class="row">
    <h1>Snake</h1>
    <div>
      <a class="btn" href="/php-task-manager/public/index.php">Nazad</a>
      <a class="btn" href="/php-task-manager/public/leaderboard.php">Leaderboard</a>
    </div>
  </header>

  <div class="card">
    <div class="hud">
      <div>Score: <b id="score">0</b></div>
      <div class="muted kbd">Kontrole: ↑ ↓ ← → | Restart: R</div>
      <button id="saveBtn" disabled>Spremi rezultat</button>
    </div>
    <p class="muted" id="status">Igra u tijeku…</p>
    <canvas id="c" width="420" height="420"></canvas>
  </div>

<script>
(() => {
  const canvas = document.getElementById('c');
  const ctx = canvas.getContext('2d');
  const scoreEl = document.getElementById('score');
  const statusEl = document.getElementById('status');
  const saveBtn = document.getElementById('saveBtn');

  const GRID = 21;
  const CELL = canvas.width / GRID;

  let snake, dir, food, score, alive, tickMs, intervalId;

  function randCell() {
    return { x: Math.floor(Math.random() * GRID), y: Math.floor(Math.random() * GRID) };
  }

  function reset() {
    snake = [{x: 10, y: 10},{x: 9, y: 10},{x: 8, y: 10}];
    dir = {x: 1, y: 0};
    food = randCell();
    score = 0;
    alive = true;
    tickMs = 120;
    scoreEl.textContent = score;
    statusEl.textContent = 'Igra u tijeku…';
    saveBtn.disabled = true;
    clearInterval(intervalId);
    intervalId = setInterval(tick, tickMs);
    draw();
  }

  function same(a,b){ return a.x===b.x && a.y===b.y; }

  function tick() {
    if (!alive) return;

    const head = snake[0];
    const next = { x: head.x + dir.x, y: head.y + dir.y };

    if (next.x < 0 || next.x >= GRID || next.y < 0 || next.y >= GRID) return gameOver();
    if (snake.some(seg => same(seg, next))) return gameOver();

    snake.unshift(next);

    if (same(next, food)) {
      score += 10;
      scoreEl.textContent = score;
      food = randCell();
      tickMs = Math.max(60, tickMs - 2);
      clearInterval(intervalId);
      intervalId = setInterval(tick, tickMs);
    } else {
      snake.pop();
    }

    draw();
  }

  function gameOver() {
    alive = false;
    statusEl.textContent = 'GAME OVER — pritisni R za restart.';
    saveBtn.disabled = false;
  }

  function draw() {
    ctx.clearRect(0,0,canvas.width,canvas.height);

    ctx.fillStyle = '#30a37a';
    ctx.fillRect(food.x*CELL, food.y*CELL, CELL, CELL);

    ctx.fillStyle = '#ffffff';
    snake.forEach((s, i) => {
      ctx.globalAlpha = i === 0 ? 1 : 0.85;
      ctx.fillRect(s.x*CELL, s.y*CELL, CELL, CELL);
    });
    ctx.globalAlpha = 1;
  }

  window.addEventListener('keydown', (e) => {
    const k = e.key;
    if (k === 'ArrowUp' && dir.y !== 1) dir = {x:0,y:-1};
    else if (k === 'ArrowDown' && dir.y !== -1) dir = {x:0,y:1};
    else if (k === 'ArrowLeft' && dir.x !== 1) dir = {x:-1,y:0};
    else if (k === 'ArrowRight' && dir.x !== -1) dir = {x:1,y:0};
    else if (k.toLowerCase() === 'r') reset();
  });

  saveBtn.addEventListener('click', async () => {
    saveBtn.disabled = true;
    const res = await fetch('/php-task-manager/public/save_score.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ score })
    });
    const data = await res.json();
    statusEl.textContent = data.ok ? 'Rezultat spremljen ✅' : ('Greška: ' + (data.error || 'nepoznato'));
  });

  reset();
})();
</script>
</body>
</html>
