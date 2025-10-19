<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>✨ Personalized Diwali Greeting ✨</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg1:#0f1724;
      --bg2:#1f2937;
      --accent:#ffb703;
      --accent-2:#ff6b6b;
      --glass: rgba(255,255,255,0.08);
    }
    *{box-sizing:border-box}
    html,body{height:100%;margin:0;font-family:'Poppins',system-ui,Segoe UI,Roboto,"Helvetica Neue",Arial}
    body{
      background: radial-gradient(1200px 600px at 10% 10%, rgba(255,183,3,0.06), transparent),
                  radial-gradient(800px 400px at 90% 80%, rgba(255,107,107,0.04), transparent),
                  linear-gradient(180deg,var(--bg1), var(--bg2));
      color: #fff;
      display:flex;align-items:center;justify-content:center;padding:32px;
    }

    .card{
      width:100%;max-width:940px;border-radius:18px;padding:36px;text-align:center;
      position:relative;overflow:hidden;
      box-shadow: 0 10px 40px rgba(2,6,23,0.6);
      background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
      backdrop-filter: blur(6px);
      border:1px solid rgba(255,255,255,0.04);
      animation: fadeIn 1s ease;
    }

    h1{
      font-size:46px;margin:0 0 10px 0;letter-spacing:1px;
      color:var(--accent);animation: glowText 2s infinite alternate;
    }
    @keyframes glowText {
      from { text-shadow:0 0 10px rgba(255,183,3,0.4),0 0 20px rgba(255,183,3,0.2); }
      to   { text-shadow:0 0 20px rgba(255,183,3,0.9),0 0 40px rgba(255,183,3,0.6); }
    }

    p.lead{margin:0 0 18px 0;font-size:18px;opacity:0.95;line-height:1.6;animation: fadeInUp 2s ease;}
    .sign{display:inline-block;margin-top:20px;padding:10px 18px;background:var(--glass);border-radius:999px;font-weight:600;backdrop-filter:blur(4px);}

    input[type=text]{
      padding:12px 16px;border:none;border-radius:14px;outline:none;width:260px;margin-right:10px;
      background:rgba(255,255,255,0.1);color:#fff;font-size:16px;text-align:center;
    }
    input[type=text]::placeholder{color:#ccc;}
    input[type=submit]{
      background:var(--accent);color:#000;font-weight:700;border:none;padding:12px 20px;border-radius:14px;cursor:pointer;
      transition:transform 0.2s ease, background 0.3s ease;
    }
    input[type=submit]:hover{background:#ffd85b;transform:scale(1.05);}
    form{margin-top:30px;animation:fadeIn 1.2s ease;}

    .glow{
      font-size:22px;color:#ffb703;text-shadow:0 0 12px rgba(255,183,3,0.6),0 0 24px rgba(255,183,3,0.4);
      margin-bottom:10px;
    }

    .about{
      margin-top:40px;
      padding:20px;
      background:rgba(255,255,255,0.05);
      border-radius:16px;
      font-size:15px;
      line-height:1.8;
      text-align:left;
      animation: fadeInUp 2s ease;
      position: relative;
      overflow:hidden;
    }
    .about h2{
      color:var(--accent);
      text-align:center;
      font-size:26px;
      margin-bottom:10px;
      animation: glowText 2s infinite alternate;
    }

    /* Crackers animation */
    .firework {
      position: absolute;
      top: 0; left: 50%;
      transform: translateX(-50%);
      width: 6px; height: 6px;
      background: transparent;
      animation: shoot 1s ease-out infinite;
    }
    .firework::before, .firework::after {
      content: '';
      position: absolute;
      width: 2px; height: 2px;
      border-radius: 50%;
      background: var(--accent);
      animation: explode 1s ease-out infinite;
    }
    @keyframes shoot {
      0% { transform: translate(-50%, 100%) scale(1); opacity: 1; }
      80% { opacity: 1; }
      100% { transform: translate(-50%, -200px) scale(0); opacity: 0; }
    }
    @keyframes explode {
      0% { transform: scale(1); opacity:1; }
      100% { transform: scale(15); opacity:0; }
    }

    /* Diya */
    .diya {
      margin: 30px auto;
      width: 100px; height: 100px; position: relative;
      animation: fadeInUp 2s ease;
    }
    .flame {
      position:absolute; top:15px; left:50%; transform:translateX(-50%);
      width:20px; height:40px; border-radius:50% 50% 40% 40%;
      background: radial-gradient(circle at 35% 20%, #fff, #ffd27a 30%, #ffae00 70%, #ff8a00);
      animation: flicker 1s infinite alternate;
    }
    .pot {
      position:absolute; bottom:0; left:50%; transform:translateX(-50%);
      width:80px; height:40px; border-radius:100px 100px 20px 20px;
      background:linear-gradient(180deg,#8c4e16,#6b3a0b);
      box-shadow:inset 0 -8px 10px rgba(0,0,0,0.5);
    }
    @keyframes flicker {
      0% { transform: translateX(-50%) scale(1); }
      50% { transform: translateX(-50%) scale(1.1); }
      100% { transform: translateX(-50%) scale(1); }
    }

    @keyframes fadeIn{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
    @keyframes fadeInUp{from{opacity:0;transform:translateY(40px);}to{opacity:1;transform:translateY(0);}}

    @media (max-width:820px){h1{font-size:34px}}
  </style>
</head>
<body>
  <div class="card">
    <?php
      $name = "";
      if(isset($_POST['submit'])){
        $name = htmlspecialchars($_POST['username']);
      }
    ?>

    <?php if(!$name): ?>
      <div class="glow">🪔 Let your name shine this Diwali 🪔</div>
      <h1>Enter Your Name Below</h1>
      <p class="lead">Type your name and watch it light up with festive cheer and warm Diwali blessings. ✨</p>
      <form method="post">
        <input type="text" name="username" placeholder="Type your name here..." required />
        <input type="submit" name="submit" value="🌟 Light My Name 🌟" />
      </form>

    <?php else: ?>
      <div class="firework"></div>
      <div class="firework" style="left:30%;animation-delay:0.3s"></div>
      <div class="firework" style="left:70%;animation-delay:0.6s"></div>

      <h1 class="animate-name">Happy Diwali, <?php echo $name; ?>! 🎆</h1>
      
      <div class="diya">
        <div class="flame"></div>
        <div class="pot"></div>
      </div>
      <p class="lead">May your life sparkle brighter than fireworks, your days glow like diyas,  
      and your heart be filled with endless joy and light. 💖🪔</p>
      <div class="sign">With Love, <strong>Suryans</strong></div>

      <div class="about">
        <h2>💫 About Suryans</h2>
        <p>Hi! I'm <strong>Suryans Mohanty</strong> — a passionate Computer Science & IT student who loves designing  
        beautiful, interactive web pages that blend creativity with technology. I enjoy turning ideas into glowing digital experiences. 🌟</p>
        <p>Wishing everyone a bright, prosperous, and peaceful Diwali filled with smiles, learning, and success! ✨</p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
