<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth   = useAuthStore()
const router = useRouter()

const name     = ref('')
const email    = ref('')
const password = ref('')
const errors   = ref({})
const general  = ref('')
const loading  = ref(false)
const showPwd  = ref(false)
const agreed   = ref(false)

async function submit() {
  errors.value  = {}
  general.value = ''
  loading.value = true
  try {
    await auth.register({ name: name.value, email: email.value, password: password.value })
    router.push('/')
  } catch (err) {
    errors.value  = err.errors ?? {}
    general.value = err.message
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-page">

    <!-- ── Left panel ── -->
    <div class="auth-left">
      <div class="auth-left-inner">
        <RouterLink to="/" class="auth-logo">
          <img src="/logo.jpg" alt="FreshMarket" class="auth-logo-img" />
          <span>FreshMarket</span>
        </RouterLink>
        <h2>Join thousands of happy shoppers</h2>
        <p>Create your free account and start shopping today.</p>

        <div class="stats-grid">
          <div class="stat-card">
            <span class="stat-num">10K+</span>
            <span class="stat-label">Products</span>
          </div>
          <div class="stat-card">
            <span class="stat-num">50K+</span>
            <span class="stat-label">Happy Customers</span>
          </div>
          <div class="stat-card">
            <span class="stat-num">99%</span>
            <span class="stat-label">Satisfaction</span>
          </div>
          <div class="stat-card">
            <span class="stat-num">24/7</span>
            <span class="stat-label">Support</span>
          </div>
        </div>

        <ul class="auth-perks">
          <li><span class="perk-icon">✅</span> Free to create an account</li>
          <li><span class="perk-icon">🔒</span> Your data is fully secure</li>
          <li><span class="perk-icon">🎁</span> Exclusive member deals</li>
        </ul>
      </div>
      <div class="auth-left-deco">🛍️</div>
    </div>

    <!-- ── Right panel ── -->
    <div class="auth-right">
      <div class="auth-card">
        <div class="auth-card-header">
          <h1>Create Account</h1>
          <p>Already have an account? <RouterLink to="/login">Sign in</RouterLink></p>
        </div>

        <div v-if="general" class="alert-error">{{ general }}</div>

        <form @submit.prevent="submit" class="auth-form" novalidate>

          <!-- Name -->
          <div class="field">
            <label for="name">Full name</label>
            <div class="input-wrap">
              <span class="input-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </span>
              <input
                id="name" v-model="name" type="text" placeholder="John Doe"
                class="input" :class="{ 'input-err': errors.name }" autocomplete="name"
              />
            </div>
            <span v-if="errors.name" class="field-error">{{ errors.name[0] }}</span>
          </div>

          <!-- Email -->
          <div class="field">
            <label for="email">Email address</label>
            <div class="input-wrap">
              <span class="input-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </span>
              <input
                id="email" v-model="email" type="email" placeholder="you@example.com"
                class="input" :class="{ 'input-err': errors.email }" autocomplete="email"
              />
            </div>
            <span v-if="errors.email" class="field-error">{{ errors.email[0] }}</span>
          </div>

          <!-- Password -->
          <div class="field">
            <label for="password">Password <span class="hint">(min. 8 characters)</span></label>
            <div class="input-wrap">
              <span class="input-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              </span>
              <input
                id="password" v-model="password" :type="showPwd ? 'text' : 'password'"
                placeholder="Create a strong password" class="input" :class="{ 'input-err': errors.password }"
                autocomplete="new-password"
              />
              <button type="button" class="pwd-toggle" @click="showPwd = !showPwd">
                <svg v-if="!showPwd" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              </button>
            </div>
            <!-- Password strength bar -->
            <div class="pwd-strength">
              <div
                class="pwd-bar"
                :style="{
                  width: password.length === 0 ? '0' : password.length < 6 ? '33%' : password.length < 10 ? '66%' : '100%',
                  background: password.length < 6 ? '#ef4444' : password.length < 10 ? '#f59e0b' : '#22c55e'
                }"
              />
            </div>
            <span v-if="errors.password" class="field-error">{{ errors.password[0] }}</span>
          </div>

          <!-- Terms -->
          <label class="checkbox-label">
            <input type="checkbox" v-model="agreed" class="checkbox" />
            <span>I agree to the <a href="#" @click.prevent>Terms of Service</a> and <a href="#" @click.prevent>Privacy Policy</a></span>
          </label>

          <button type="submit" class="btn-submit" :disabled="loading || !agreed">
            <span v-if="loading" class="btn-spinner" />
            <span v-else>Create Account →</span>
          </button>
        </form>

        <div class="auth-divider"><span>or sign up with</span></div>

        <div class="social-btns">
          <button class="social-btn" disabled>
            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Google
          </button>
          <button class="social-btn" disabled>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            Facebook
          </button>
        </div>
      </div>
    </div>

  </div>
</template>

<style scoped>
.auth-page {
  display: grid;
  grid-template-columns: 1fr 1fr;
  min-height: calc(100vh - var(--nav-h));
}
@media(max-width: 900px) {
  .auth-page { grid-template-columns: 1fr; }
  .auth-left  { display: none; }
}

/* ── Left ───────────────────────────────────────────── */
.auth-left {
  background: linear-gradient(145deg, #065f46 0%, #10b981 50%, #34d399 100%);
  color: #fff;
  display: flex; flex-direction: column; justify-content: space-between;
  padding: 3.5rem; position: relative; overflow: hidden;
}
.auth-left::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  opacity: 0.5;
}
.auth-left-inner { position: relative; z-index: 1; }
.auth-logo {
  font-size: 1.5rem; font-weight: 800; color: #fff;
  display: inline-flex; align-items: center; gap: .5rem;
  margin-bottom: 2.5rem;
}
.auth-logo-img {
  width: 38px; height: 38px; border-radius: 50%; object-fit: cover;
}
.auth-left h2 { font-size: 1.8rem; font-weight: 800; margin-bottom: .75rem; color: #fff; line-height: 1.3; }
.auth-left p  { color: rgba(255,255,255,.7); font-size: 1rem; margin-bottom: 2rem; }

.stats-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
  margin-bottom: 2rem;
}
.stat-card {
  background: rgba(255,255,255,.1); border-radius: 10px;
  padding: 1rem; display: flex; flex-direction: column; gap: .2rem;
  border: 1px solid rgba(255,255,255,.15);
}
.stat-num { font-size: 1.5rem; font-weight: 800; color: #fff; }
.stat-label { font-size: .78rem; color: rgba(255,255,255,.65); }

.auth-perks { list-style: none; display: flex; flex-direction: column; gap: .9rem; }
.auth-perks li {
  display: flex; align-items: center; gap: .75rem;
  font-size: .95rem; color: rgba(255,255,255,.85);
}
.perk-icon {
  width: 36px; height: 36px; background: rgba(255,255,255,.1);
  border-radius: 8px; display: flex; align-items: center; justify-content: center;
  font-size: 1rem; flex-shrink: 0;
}

.auth-left-deco {
  font-size: 12rem; line-height: 1;
  position: absolute; bottom: -1.5rem; right: -1.5rem;
  opacity: .07; user-select: none;
}

/* ── Right ──────────────────────────────────────────── */
.auth-right {
  display: flex; align-items: center; justify-content: center;
  background: #f8f9fa; padding: 2rem;
}
.auth-card {
  width: 100%; max-width: 460px;
  background: #fff; border-radius: 20px;
  box-shadow: 0 20px 60px rgba(16,185,129,.15);
  padding: 3rem;
  border: 1px solid rgba(16,185,129,.08);
}
.auth-card-header { margin-bottom: 1.5rem; }
.auth-card-header h1 { font-size: 2rem; font-weight: 800; color: #065f46; margin-bottom: .5rem; letter-spacing: -0.5px; }
.auth-card-header p  { color: #6b8e7a; font-size: .95rem; }
.auth-card-header a  { color: #10b981; font-weight: 600; }
.auth-card-header a:hover { text-decoration: underline; }

/* Form */
.auth-form { display: flex; flex-direction: column; gap: 1.1rem; }

.field { display: flex; flex-direction: column; gap: .3rem; }
label { font-size: .85rem; font-weight: 600; color: #444; display: flex; align-items: center; gap: .5rem; }
.hint { font-weight: 400; color: #aaa; font-size: .8rem; }

.input-wrap { position: relative; display: flex; align-items: center; }
.input-icon { position: absolute; left: .9rem; color: #aaa; display: flex; align-items: center; }
.input {
  width: 100%; padding: .85rem 1rem .85rem 2.8rem;
  border: 2px solid #d1fae5; border-radius: 12px;
  font-size: 1rem; transition: all .25s ease;
  background: #f0fdf4;
}
.input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 4px rgba(16,185,129,.12); background: #fff; }
.input-err { border-color: #ef4444 !important; }

.pwd-toggle {
  position: absolute; right: .9rem; background: none; border: none;
  color: #aaa; padding: 0; display: flex; align-items: center;
}
.pwd-toggle:hover { color: #555; }

/* Password strength */
.pwd-strength {
  height: 3px; background: #e4e4e7; border-radius: 2px; overflow: hidden; margin-top: .3rem;
}
.pwd-bar { height: 100%; border-radius: 2px; transition: width .3s, background .3s; }

.field-error { color: #ef4444; font-size: .8rem; }
.alert-error {
  background: #fff0f2; border: 1px solid #fecdd3; color: #b91c1c;
  padding: .75rem 1rem; border-radius: 8px; font-size: .88rem; margin-bottom: 1rem;
}

/* Checkbox */
.checkbox-label {
  display: flex; align-items: flex-start; gap: .6rem;
  font-size: .85rem; color: #555; cursor: pointer; font-weight: 400;
}
.checkbox { width: 18px; height: 18px; margin-top: 2px; accent-color: #10b981; flex-shrink: 0; }
.checkbox-label a { color: #10b981; font-weight: 600; }

/* Submit */
.btn-submit {
  width: 100%; padding: 1rem;
  background: linear-gradient(135deg, #10b981, #059669);
  color: #fff; border: none; border-radius: 12px;
  font-size: 1rem; font-weight: 700;
  transition: all .25s ease; display: flex; align-items: center; justify-content: center; gap: .5rem;
  margin-top: .5rem; box-shadow: 0 4px 15px rgba(16,185,129,.2);
}
.btn-submit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(16,185,129,.35);
  background: linear-gradient(135deg, #059669, #047857);
}
.btn-submit:disabled { opacity: .5; cursor: not-allowed; }

.btn-spinner {
  width: 18px; height: 18px; border-radius: 50%;
  border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
  animation: spin .6s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Divider */
.auth-divider {
  display: flex; align-items: center; gap: 1rem;
  margin: 1.4rem 0 1.2rem; color: #aaa; font-size: .82rem;
}
.auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: #e4e4e7; }

/* Social */
.social-btns { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
.social-btn {
  display: flex; align-items: center; justify-content: center; gap: .6rem;
  padding: .65rem 1rem; border: 1.5px solid #e4e4e7; border-radius: 8px;
  background: #fff; font-size: .88rem; font-weight: 600; color: #444;
  cursor: not-allowed; opacity: .6;
}
</style>
