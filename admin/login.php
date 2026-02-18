<?php
session_start();
if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    if($username=="admin" && $password=="1234"){
        $_SESSION['admin']="yes";
        header("Location: dashboard.php");
    }else{
        $error = "Invalid credentials. Access denied.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — Secure Access</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Syne:wght@300;400;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root{
  --bg:#06060a;
  --card:#13131b;
  --border:rgba(255,255,255,0.07);
  --gold:#d4a853;
  --gold-dim:#a07c38;
  --text:#f0ece3;
  --muted:#5a5670;
  --error:#e05555;
}

html,body{height:100%;overflow:hidden}

body{
  background:var(--bg);
  display:flex;align-items:center;justify-content:center;
  font-family:'Syne',sans-serif;
  position:relative;
}

.bg-scene{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden;}

.orb{position:absolute;border-radius:50%;filter:blur(80px);animation:drift 18s ease-in-out infinite alternate;}
.orb-1{width:600px;height:600px;top:-200px;left:-100px;background:radial-gradient(circle,rgba(212,168,83,0.12),transparent 70%)}
.orb-2{width:500px;height:500px;bottom:-150px;right:-100px;background:radial-gradient(circle,rgba(100,80,200,0.1),transparent 70%);animation-delay:-9s}
.orb-3{width:300px;height:300px;top:40%;left:40%;background:radial-gradient(circle,rgba(212,168,83,0.06),transparent 70%);animation-delay:-4s;animation-duration:12s}

@keyframes drift{
  0%{transform:translate(0,0) scale(1)}
  100%{transform:translate(40px,30px) scale(1.08)}
}

.bg-grid{
  position:fixed;inset:0;pointer-events:none;z-index:0;
  background-image:
    linear-gradient(rgba(255,255,255,0.025) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,0.025) 1px,transparent 1px);
  background-size:80px 80px;
  mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black 40%,transparent 100%);
}

.scanlines{
  position:fixed;inset:0;pointer-events:none;z-index:0;
  background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.08) 2px,rgba(0,0,0,0.08) 4px);
}

.card{
  position:relative;z-index:1;
  width:min(460px,95vw);
  background:var(--card);
  border:1px solid var(--border);
  border-radius:2px;
  overflow:hidden;
  box-shadow:
    0 0 0 1px rgba(212,168,83,0.08),
    0 32px 80px rgba(0,0,0,0.7),
    0 0 120px rgba(212,168,83,0.06),
    inset 0 1px 0 rgba(255,255,255,0.06);
  animation:emerge 0.9s cubic-bezier(0.16,1,0.3,1) both;
}

@keyframes emerge{
  from{opacity:0;transform:translateY(40px) scale(0.97)}
  to{opacity:1;transform:translateY(0) scale(1)}
}

.card::before{
  content:'';
  position:absolute;top:0;left:0;right:0;height:2px;
  background:linear-gradient(90deg,transparent,var(--gold),var(--gold-dim),transparent);
  z-index:2;
}

.card-header{
  padding:48px 48px 32px;
  text-align:center;
  border-bottom:1px solid var(--border);
}

.monogram{
  width:60px;height:60px;
  margin:0 auto 24px;
  border:1px solid rgba(212,168,83,0.3);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  position:relative;
  background:radial-gradient(circle at center,rgba(212,168,83,0.08),transparent);
}

.monogram::before{
  content:'';position:absolute;inset:-4px;border-radius:50%;
  border:1px solid rgba(212,168,83,0.12);
  animation:pulse-ring 3s ease-in-out infinite;
}

.monogram::after{
  content:'';position:absolute;inset:-9px;border-radius:50%;
  border:1px solid rgba(212,168,83,0.06);
  animation:pulse-ring 3s ease-in-out infinite 0.5s;
}

@keyframes pulse-ring{
  0%,100%{opacity:1;transform:scale(1)}
  50%{opacity:0.4;transform:scale(1.05)}
}

.monogram svg{width:22px;height:22px;fill:none;stroke:var(--gold);stroke-width:1.5;}

.card-title{
  font-family:'Playfair Display',serif;
  font-size:1.75rem;font-weight:400;
  color:var(--text);letter-spacing:0.01em;margin-bottom:6px;
}
.card-title em{font-style:italic;color:var(--gold);}

.card-sub{
  font-size:10px;letter-spacing:0.35em;
  color:var(--muted);text-transform:uppercase;
}

.card-body{padding:40px 48px 48px;}

.error-box{
  display:flex;align-items:center;gap:10px;
  background:rgba(224,85,85,0.08);
  border:1px solid rgba(224,85,85,0.25);
  border-radius:2px;
  padding:12px 16px;margin-bottom:28px;
  animation:shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
}

@keyframes shake{
  10%,90%{transform:translateX(-2px)}
  20%,80%{transform:translateX(4px)}
  30%,50%,70%{transform:translateX(-4px)}
  40%,60%{transform:translateX(4px)}
}

.error-dot{
  width:6px;height:6px;border-radius:50%;
  background:var(--error);flex-shrink:0;
  box-shadow:0 0 8px var(--error);
}

.error-box span{font-size:11px;letter-spacing:0.1em;color:var(--error);text-transform:uppercase;}

.field{margin-bottom:28px;position:relative;}

.field label{
  display:block;font-size:9px;letter-spacing:0.4em;
  color:var(--muted);text-transform:uppercase;
  margin-bottom:12px;transition:color 0.2s;
}

.field:focus-within label{color:var(--gold);}

.input-wrap{position:relative;}

.input-wrap input{
  width:100%;
  background:rgba(255,255,255,0.03);
  border:1px solid rgba(255,255,255,0.08);
  border-radius:2px;
  padding:14px 44px 14px 16px;
  font-family:'Syne',sans-serif;font-size:13px;
  color:var(--text);outline:none;
  transition:border-color 0.25s,background 0.25s,box-shadow 0.25s;
  letter-spacing:0.04em;
}

.input-wrap input::placeholder{color:rgba(255,255,255,0.15);}

.input-wrap input:focus{
  border-color:rgba(212,168,83,0.4);
  background:rgba(212,168,83,0.04);
  box-shadow:0 0 0 3px rgba(212,168,83,0.06),inset 0 0 20px rgba(212,168,83,0.02);
}

.input-icon{
  position:absolute;right:14px;top:50%;transform:translateY(-50%);
  pointer-events:none;opacity:0.25;transition:opacity 0.2s;
}

.field:focus-within .input-icon{opacity:0.6;}
.input-icon svg{width:16px;height:16px;fill:none;stroke:var(--gold);stroke-width:1.5;}

.strength-bar{height:2px;margin-top:8px;background:rgba(255,255,255,0.05);border-radius:2px;overflow:hidden;}
.strength-fill{height:100%;width:0;background:linear-gradient(90deg,var(--gold-dim),var(--gold));border-radius:2px;transition:width 0.4s ease;}

.btn{
  width:100%;margin-top:8px;padding:16px;
  background:transparent;
  border:1px solid rgba(212,168,83,0.3);
  border-radius:2px;
  font-family:'Syne',sans-serif;font-size:10px;font-weight:600;
  letter-spacing:0.4em;text-transform:uppercase;
  color:var(--gold);cursor:pointer;
  position:relative;overflow:hidden;
  transition:border-color 0.3s,color 0.3s;
}

.btn-bg{
  position:absolute;inset:0;
  background:linear-gradient(135deg,var(--gold-dim),var(--gold));
  transform:translateY(101%);
  transition:transform 0.45s cubic-bezier(0.77,0,0.175,1);
}

.btn:hover .btn-bg{transform:translateY(0);}
.btn:hover{border-color:var(--gold);color:var(--bg);}
.btn:active{transform:scale(0.99);}
.btn-label{position:relative;z-index:1;display:flex;align-items:center;justify-content:center;gap:10px;}
.btn-arrow{transition:transform 0.3s;display:inline-block;}
.btn:hover .btn-arrow{transform:translateX(4px);}

.card-footer{
  border-top:1px solid var(--border);
  padding:20px 48px;
  display:flex;align-items:center;justify-content:space-between;
}

.status{display:flex;align-items:center;gap:8px;}

.status-dot{
  width:6px;height:6px;border-radius:50%;
  background:#3ecf8e;box-shadow:0 0 10px #3ecf8e;
  animation:blink 2.5s ease-in-out infinite;
}

@keyframes blink{0%,100%{opacity:1}50%{opacity:0.3}}

.status-text{font-size:9px;letter-spacing:0.25em;color:var(--muted);text-transform:uppercase;}
.badge{font-size:9px;letter-spacing:0.2em;color:rgba(255,255,255,0.1);text-transform:uppercase;}

@media(max-width:500px){
  .card-header,.card-body,.card-footer{padding-left:28px;padding-right:28px;}
}
</style>
</head>
<body>

<div class="bg-scene">
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
</div>
<div class="bg-grid"></div>
<div class="scanlines"></div>

<div class="card">

  <div class="card-header">
    <div class="monogram">
      <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
    </div>
    <h1 class="card-title">Admin <em>Portal</em></h1>
    <p class="card-sub">Restricted Access Only</p>
  </div>

  <div class="card-body">

    <?php if(isset($error)): ?>
    <div class="error-box">
      <div class="error-dot"></div>
      <span><?php echo htmlspecialchars($error); ?></span>
    </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

      <div class="field">
        <label>Username</label>
        <div class="input-wrap">
          <input type="text" name="username" placeholder="Enter your username" required
            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
          <span class="input-icon">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </span>
        </div>
      </div>

      <div class="field">
        <label>Password</label>
        <div class="input-wrap">
          <input type="password" name="password" id="pwInput" placeholder="••••••••••" required>
          <span class="input-icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </span>
        </div>
        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
      </div>

      <button type="submit" name="login" class="btn">
        <div class="btn-bg"></div>
        <span class="btn-label">Authenticate <span class="btn-arrow">→</span></span>
      </button>

    </form>
  </div>

  <div class="card-footer">
    <div class="status">
      <div class="status-dot"></div>
      <span class="status-text">Secure Connection</span>
    </div>
    <span class="badge">v2.0.0</span>
  </div>

</div>

<script>
document.getElementById('pwInput').addEventListener('input', function(){
  const len = this.value.length;
  const fill = document.getElementById('strengthFill');
  fill.style.width = Math.min(len / 16 * 100, 100) + '%';
});
</script>

</body>
</html>