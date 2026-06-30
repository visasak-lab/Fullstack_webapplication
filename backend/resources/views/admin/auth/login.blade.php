<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Admin Login — ShopZone</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    background: #f0f4f8;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}

/* ── decorative corner shapes ── */
body::before {
    content: '';
    position: fixed; top: -60px; right: -60px;
    width: 200px; height: 200px;
    background: #e05c6e;
    border-radius: 50%;
    z-index: 0;
}
body::after {
    content: '';
    position: fixed; bottom: -80px; left: -80px;
    width: 220px; height: 220px;
    background: #f5c842;
    border-radius: 50%;
    z-index: 0;
}

/* ── card wrapper ── */
.wrapper {
    position: relative; z-index: 1;
    display: flex;
    width: 100%; max-width: 860px;
    min-height: 520px;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 24px 80px rgba(0,0,0,.18);
}

/* ── LEFT panel ── */
.panel-left {
    width: 42%;
    background: linear-gradient(160deg, #3dbf8e 0%, #2aa876 50%, #1f8f62 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 2.5rem;
    position: relative;
    overflow: hidden;
    text-align: center;
}

/* decorative diamonds */
.panel-left::before {
    content: '';
    position: absolute; top: 18%; left: 12%;
    width: 28px; height: 28px;
    background: rgba(255,255,255,.18);
    transform: rotate(45deg);
    border-radius: 4px;
}
.panel-left::after {
    content: '';
    position: absolute; bottom: 22%; right: 14%;
    width: 18px; height: 18px;
    background: rgba(255,255,255,.13);
    transform: rotate(45deg);
    border-radius: 3px;
}

.logo {
    display: flex; align-items: center; gap: .5rem;
    position: absolute; top: 1.6rem; left: 1.8rem;
}
.logo-box {
    width: 34px; height: 34px;
    border: 2px solid rgba(255,255,255,.6);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
}
.logo-name { color: #fff; font-weight: 700; font-size: .9rem; letter-spacing: .5px; }

.panel-left h2 {
    color: #fff;
    font-size: 2rem; font-weight: 800;
    line-height: 1.2; margin-bottom: 1rem;
}
.panel-left p {
    color: rgba(255,255,255,.75);
    font-size: .88rem; line-height: 1.7;
    margin-bottom: 2.2rem;
}
.btn-signin {
    display: inline-block;
    padding: .75rem 2.5rem;
    border: 2px solid rgba(255,255,255,.8);
    border-radius: 40px;
    color: #fff;
    font-size: .85rem; font-weight: 600;
    letter-spacing: 1.5px; text-transform: uppercase;
    cursor: default;
    background: transparent;
    text-decoration: none;
}

/* ── RIGHT panel ── */
.panel-right {
    flex: 1;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 2.8rem;
}

.form-box { width: 100%; max-width: 340px; }

.form-box h1 {
    font-size: 1.7rem; font-weight: 800;
    color: #2aa876;
    text-align: center;
    margin-bottom: 1.6rem;
    letter-spacing: -.3px;
}

/* error box */
.error-box {
    background: #fff0f0;
    border: 1px solid #fecaca;
    color: #dc2626;
    border-radius: 10px;
    padding: .7rem 1rem;
    font-size: .82rem;
    margin-bottom: 1.2rem;
    display: flex; align-items: center; gap: .5rem;
}

/* fields */
.field { margin-bottom: 1rem; }

.input-wrap {
    display: flex; align-items: center;
    background: #eef6f2;
    border: 1.5px solid transparent;
    border-radius: 10px;
    padding: 0 1rem;
    transition: border-color .2s, box-shadow .2s;
}
.input-wrap:focus-within {
    border-color: #3dbf8e;
    box-shadow: 0 0 0 3px rgba(61,191,142,.1);
    background: #fff;
}
.input-wrap svg { color: #94a3b8; flex-shrink: 0; transition: color .2s; }
.input-wrap:focus-within svg { color: #3dbf8e; }

.input-wrap input {
    flex: 1;
    padding: .82rem .75rem;
    border: none; background: transparent;
    font-family: inherit; font-size: .9rem;
    color: #1a1a2e; outline: none;
}
.input-wrap input::placeholder { color: #aab5c0; }

.eye-btn {
    background: none; border: none; cursor: pointer;
    color: #94a3b8; padding: .25rem;
    display: flex; align-items: center;
    transition: color .2s;
}
.eye-btn:hover { color: #3dbf8e; }

/* submit */
.submit-btn {
    width: 100%; margin-top: .5rem;
    padding: .9rem;
    background: #3dbf8e;
    color: #fff;
    border: none; border-radius: 40px;
    font-family: inherit; font-size: .88rem;
    font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; cursor: pointer;
    transition: background .2s, transform .2s, box-shadow .2s;
    position: relative; overflow: hidden;
}
.submit-btn:hover {
    background: #2aa876;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(42,168,118,.35);
}
.submit-btn:active { transform: translateY(0); }

.spin {
    display: none;
    width: 18px; height: 18px;
    border: 2px solid rgba(255,255,255,.35);
    border-top-color: #fff;
    border-radius: 50%;
    animation: sp .6s linear infinite;
    margin: 0 auto;
}
.submit-btn.loading .btn-text { display: none; }
.submit-btn.loading .spin { display: inline-block; }
@keyframes sp { to { transform: rotate(360deg); } }

@media (max-width: 700px) {
    .panel-left { display: none; }
    .panel-right { padding: 2.5rem 1.8rem; }
}
</style>
</head>
<body>

<div class="wrapper">

    {{-- LEFT --}}
    <div class="panel-left">
        <div class="logo">
            <div class="logo-box">🛒</div>
            <span class="logo-name">ShopZone</span>
        </div>

        <h2>Welcome Back!</h2>
        <p>To keep connected with us please<br>login with your personal info</p>
        <span class="btn-signin">SIGN IN</span>
    </div>

    {{-- RIGHT --}}
    <div class="panel-right">
        <div class="form-box">

            <h1>Admin Login</h1>

            @if($errors->any())
            <div class="error-box">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" id="loginForm">
                @csrf

                <div class="field">
                    <div class="input-wrap">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input id="email" name="email" type="email"
                               value="{{ old('email') }}"
                               placeholder="Email" autocomplete="email" required />
                    </div>
                </div>

                <div class="field">
                    <div class="input-wrap">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input id="password" name="password" type="password"
                               placeholder="Password" autocomplete="current-password" required />
                        <button type="button" class="eye-btn" onclick="togglePwd()" tabindex="-1">
                            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <span class="btn-text">SIGN IN</span>
                    <span class="spin"></span>
                </button>
            </form>

        </div>
    </div>

</div>

<script>
function togglePwd() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}

document.getElementById('loginForm').addEventListener('submit', function() {
    document.getElementById('submitBtn').classList.add('loading');
});
</script>
</body>
</html>
