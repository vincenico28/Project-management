<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Purple Login</title>
  <style>
    :root{
      --purple-1: #6a0dad; /* deep purple */
      --purple-2: #7b2cff; /* lighter purple */
      --white: #ffffff;
      --muted: #6b6b6b;
    }

    html,body{
      height:100%;
      margin:0;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(135deg, var(--purple-1) 0%, var(--purple-2) 100%);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* center container */
    .page{
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:24px;
    }

    .login-box{
      background: var(--white);
      width:100%;
      max-width:420px;
      border-radius:16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.18);
      padding:32px;
      box-sizing:border-box;
    }

    .brand{
      text-align:center;
      margin-bottom:18px;
    }

    .brand h1{
      margin:0;
      font-size:20px;
      letter-spacing:0.2px;
      color:var(--purple-1);
    }

    form{
      display:flex;
      flex-direction:column;
      gap:12px;
    }

    label{
      font-size:13px;
      color:var(--muted);
    }

    input[type="text"], input[type="password"]{
      width:100%;
      padding:12px 14px;
      border-radius:10px;
      border:1px solid #e6e6e6;
      font-size:15px;
      box-sizing:border-box;
      outline:none;
      transition: box-shadow .15s ease, border-color .15s ease;
    }

    input[type="text"]:focus, input[type="password"]:focus{
      border-color: var(--purple-1);
      box-shadow: 0 4px 16px rgba(106,13,173,0.12);
    }

    .actions{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-top:6px;
    }

    .btn{
      appearance:none;
      -webkit-appearance:none;
      border:0;
      background: linear-gradient(90deg,var(--purple-1),var(--purple-2));
      color:var(--white);
      padding:10px 16px;
      border-radius:10px;
      font-weight:600;
      cursor:pointer;
      font-size:15px;
      box-shadow: 0 6px 18px rgba(123,44,255,0.18);
    }

    .btn:active{ transform:translateY(1px); }

    .small-link{
      font-size:13px;
      color:var(--muted);
      text-decoration:none;
    }

    .foot{
      margin-top:14px;
      text-align:center;
      font-size:13px;
      color:#9a9a9a;
    }

    @media (max-width:420px){
      .login-box{ padding:20px; border-radius:12px; }
    }
  </style>
</head>
<body>
  <div class="page">
    <main class="login-box" role="main">
      <div class="brand">
        <h1>Welcome back</h1>
      </div>

      <form action="#" method="post" onsubmit="event.preventDefault(); alert('Logged in (demo)');">
        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="text" placeholder="you@example.com" required />
        </div>

        <div>
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="Enter your password" required />
        </div>

        <div class="actions">
          <a class="small-link" href="#">Forgot?</a>
          <button class="btn" type="submit">Sign in</button>
        </div>

        <div class="foot">Don't have an account? <a href="#">Sign up</a></div>
      </form>
    </main>
  </div>
</body>
</html>
