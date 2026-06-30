<template>
  <div class="login-page">
    <div class="login-card">

      <!-- Logo & University Name -->
      <div class="brand">
        <div class="logo-placeholder">M</div>
        <h1>UNIVERSITAS KRISTEN MARANATHA</h1>
      </div>

      <!-- Login Form -->
      <form @submit.prevent="handleLogin" class="login-form">

        <div class="field">
          <label for="username">Username</label>
          <div class="input-group">
            <span class="input-icon">👤</span>
            <input
              id="username"
              v-model="username"
              type="text"
              placeholder="Enter your username"
              autocomplete="username"
            />
          </div>
        </div>

        <div class="field">
          <div class="label-row">
            <label for="password">Password</label>
            <a href="#" class="forgot-link">Forgot Password?</a>
          </div>
          <div class="input-group">
            <span class="input-icon">🔒</span>
            <input
              id="password"
              v-model="password"
              type="password"
              placeholder="Enter your password"
              autocomplete="current-password"
            />
          </div>
        </div>

        <button type="submit" class="login-btn">Login to Wifi</button>

      </form>

      <!-- Register Link -->
      <p class="register-link">
        Don't have an account?
        <a href="#">Register Now</a>
      </p>

      <!-- Footer -->
      <div class="footer">
        <div class="footer-links">
          <a href="#">Terms and Services</a>
          <span>•</span>
          <span>© 2019 Universitas Kristen Maranatha</span>
          <span>•</span>
          <span>Powered by NOC</span>
        </div>
        <p class="contact">
          Have a problem? Contact us at
          <a href="mailto:NOC@maranatha.edu">NOC@maranatha.edu</a>
        </p>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const username = ref('')
const password = ref('')

function handleLogin() {
  if (!username.value || !password.value) {
    alert('Please enter username and password')
    return
  }
  console.log('Login attempt:', { username: username.value, password: password.value })
  alert(`Logging in as: ${username.value}`)
}
</script>

<style scoped>
.login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #faf6f0 0%, #f0ebe4 100%);
  font-family: 'Inter', 'Segoe UI', sans-serif;
  padding: 1.5rem;
}

.login-card {
  background: #ffffff;
  border-radius: 20px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
  padding: 3rem 2.5rem;
  width: 100%;
  max-width: 440px;
  animation: slideUp .4s ease;
}
@keyframes slideUp {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* Brand */
.brand { text-align: center; margin-bottom: 2rem; }
.logo-placeholder {
  width: 72px; height: 72px;
  background: #800000;
  border-radius: 50%;
  margin: 0 auto 1rem;
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: 2rem; font-weight: 700;
  box-shadow: 0 4px 12px rgba(128, 0, 0, 0.25);
  transition: transform .2s;
}
.logo-placeholder:hover { transform: scale(1.05); }
.brand h1 {
  font-weight: 700; font-size: 1.1rem;
  color: #800000; letter-spacing: .5px;
  line-height: 1.3; margin: 0; text-transform: uppercase;
}

/* Form */
.login-form { display: flex; flex-direction: column; gap: 1.5rem; }
.field { display: flex; flex-direction: column; gap: .35rem; }
.label-row { display: flex; justify-content: space-between; align-items: center; }

label { font-size: .85rem; font-weight: 600; color: #333; letter-spacing: .3px; }

.forgot-link {
  font-size: .8rem; color: #800000;
  text-decoration: none; font-weight: 500;
}
.forgot-link:hover { text-decoration: underline; }

.input-group { position: relative; display: flex; align-items: center; }
.input-icon {
  position: absolute; left: 1rem;
  font-size: .9rem; pointer-events: none;
  opacity: .6;
}
.input-group input {
  width: 100%;
  padding: .85rem 1rem .85rem 2.8rem;
  border: 1.5px solid #e0d9d0;
  border-radius: 10px;
  font-size: .95rem;
  background: #faf8f6;
  outline: none;
  color: #1a1a1a;
  transition: border-color .25s, box-shadow .25s, background .25s;
}
.input-group input::placeholder { color: #bbb; }
.input-group input:focus {
  border-color: #800000;
  background: #fff;
  box-shadow: 0 0 0 4px rgba(128, 0, 0, .07);
}
.input-group input:hover:not(:focus) { border-color: #c0a898; }

/* Button */
.login-btn {
  width: 100%; padding: .9rem;
  background: #800000; color: #fff;
  border: none; border-radius: 10px;
  font-size: 1rem; font-weight: 700;
  letter-spacing: .5px; cursor: pointer;
  box-shadow: 0 4px 14px rgba(128, 0, 0, .2);
  transition: background .25s, transform .2s, box-shadow .2s;
  margin-top: .25rem;
}
.login-btn:hover {
  background: #9a0000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(128, 0, 0, .28);
}
.login-btn:active { transform: translateY(0); }

/* Register */
.register-link {
  text-align: center; margin: 1.5rem 0 1.8rem;
  font-size: .9rem; color: #666;
}
.register-link a {
  color: #c9a96e; font-weight: 600;
  text-decoration: none; transition: color .2s;
}
.register-link a:hover { color: #b8964a; text-decoration: underline; }

/* Footer */
.footer {
  border-top: 1px solid #eee;
  padding-top: 1.5rem;
  text-align: center;
  font-size: .75rem; color: #888;
}
.footer-links {
  display: flex; justify-content: center;
  flex-wrap: wrap; gap: .3rem .7rem; margin-bottom: .5rem;
}
.footer-links a { color: #800000; text-decoration: none; font-weight: 500; }
.footer-links a:hover { text-decoration: underline; }
.contact { color: #999; font-size: .75rem; margin: .3rem 0 0; }
.contact a { color: #800000; font-weight: 500; text-decoration: none; }
.contact a:hover { text-decoration: underline; }

@media (max-width: 480px) {
  .login-card { padding: 2rem 1.5rem; }
  .brand h1 { font-size: .95rem; }
  .logo-placeholder { width: 60px; height: 60px; font-size: 1.6rem; }
}
</style>
