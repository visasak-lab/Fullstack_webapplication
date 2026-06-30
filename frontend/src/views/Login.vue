<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth   = useAuthStore()
const router = useRouter()
const route  = useRoute()

const email    = ref('')
const password = ref('')
const showPwd  = ref(false)
const loading  = ref(false)
const serverErrors = ref({})
const general      = ref('')

const emailError    = computed(() => !email.value ? 'Required' : !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value) ? 'Invalid email' : '')
const passwordError = computed(() => !password.value ? 'Required' : password.value.length < 6 ? 'Min 6 chars' : '')
const isFormValid   = computed(() => !emailError.value && !passwordError.value)

let t = null
watch(email,    () => { clearTimeout(t); t = setTimeout(() => { delete serverErrors.value.email;    general.value = '' }, 400) })
watch(password, () => { clearTimeout(t); t = setTimeout(() => { delete serverErrors.value.password; general.value = '' }, 400) })

async function submit() {
  serverErrors.value = {}; general.value = ''
  if (!isFormValid.value) return
  loading.value = true
  try {
    await auth.login({ email: email.value.trim(), password: password.value })
    router.push(route.query.redirect || '/')
  } catch (err) {
    serverErrors.value = err.errors ?? {}
    // Only show general message if there are no field-level errors to display
    if (!Object.keys(serverErrors.value).length) {
      general.value = err.message || 'Login failed.'
    }
  } finally { loading.value = false }
}

function socialLogin(p) { window.location.href = `http://localhost:8000/api/auth/${p}/redirect` }
onMounted(() => document.getElementById('email')?.focus())
</script>

<template>
  <div class="login-root">

    <!-- Floating bg blobs -->
    <span class="bg-blob" style="width:280px;height:280px;top:-100px;left:-100px;opacity:.07"></span>
    <span class="bg-blob" style="width:180px;height:180px;bottom:40px;right:50px;opacity:.06"></span>
    <span class="bg-blob" style="width:90px;height:90px;top:55%;left:4%;opacity:.05"></span>
    <span class="bg-blob" style="width:55px;height:55px;top:18%;right:14%;opacity:.05"></span>

    <!-- Centered white card with form -->
    <div class="center">
      <div class="white-card">

        <!-- Brand -->
        <div class="brand">
          <img src="/logo.jpg" alt="FreshMarket" class="brand-logo" />
          <div>
            <div class="brand-name">FRESHMARKET</div>
            <div class="brand-sub">Fresh Produce Store</div>
          </div>
        </div>

        <h1>Sign In</h1>
        <p class="subtitle">Welcome back! Please sign in to your account.</p>

        <div v-if="general" class="err-box" role="alert">{{ general }}</div>

        <form @submit.prevent="submit" novalidate>

          <div class="f">
            <label for="email">Email</label>
            <input id="email" v-model.trim="email" type="email"
              placeholder="Enter your email" class="inp"
              :class="{ err: serverErrors.email }" autocomplete="email"/>
            <span v-if="serverErrors.email" class="fe">{{ serverErrors.email[0] }}</span>
          </div>

          <div class="f">
            <div class="pr">
              <label for="password">Password</label>
              <RouterLink to="/forgot-password" class="forgot">Forgot Password?</RouterLink>
            </div>
            <div class="pw">
              <input id="password" v-model="password"
                :type="showPwd ? 'text' : 'password'"
                placeholder="Enter your password" class="inp"
                :class="{ err: serverErrors.password }" autocomplete="current-password"/>
              <button type="button" class="eye" @click="showPwd=!showPwd">
                <svg v-if="!showPwd" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg v-else width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              </button>
            </div>
            <span v-if="serverErrors.password" class="fe">{{ serverErrors.password[0] }}</span>
          </div>

          <button type="submit" class="login-btn" :disabled="!isFormValid || loading">
            <span v-if="loading" class="spin"></span>
            <span v-else>Sign In →</span>
          </button>

        </form>

        <p class="reg">Don't have an account? <RouterLink to="/register">Register Now</RouterLink></p>

        <div class="div"><span>or continue with</span></div>

        <div class="socs">
          <button class="soc" @click="socialLogin('google')">
            <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Google
          </button>
        </div>

        <div class="card-footer">© {{ new Date().getFullYear() }} FreshMarket</div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Force full screen over everything */
.login-root {
  position: fixed;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #10b981 0%, #065f46 100%);
  overflow: hidden;
  z-index: 9999;
}

/* bg blobs */
.bg-blob {
  position: absolute; border-radius: 50%;
  background: #fff; pointer-events: none;
}

/* ── CENTER ── */
.center {
  display: flex; align-items: center; justify-content: center;
  padding: 2rem;
  width: 100%;
}

.white-card {
  background: #fff;
  border-radius: 20px;
  width: 100%; max-width: 440px;
  padding: 2.5rem 2.25rem 2rem;
  display: flex; flex-direction: column;
  box-shadow: 0 25px 80px rgba(0,0,0,.25);
  animation: fadeUp .5s ease;
}
@keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }

.brand { display:flex; align-items:center; gap:.7rem; margin-bottom:1.5rem; }
.brand-logo { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; }
.brand-name { font-size:.85rem; font-weight:800; color:#065f46; text-transform:uppercase; letter-spacing:.8px; }
.brand-sub  { font-size:.7rem; color:#888; }

h1 {
  font-size:2rem; font-weight:700; color:#065f46;
  margin-bottom:.5rem; letter-spacing:-.5px;
}
.subtitle { font-size:.95rem; color:#666; margin-bottom:1.5rem; }

/* form fields */
.f { margin-bottom:1.25rem; display:block; }
label { display:block; font-size:.85rem; font-weight:600; color:#333; margin-bottom:.4rem; }
.pr { display:flex; justify-content:space-between; align-items:center; margin-bottom:.4rem; }
.pr label { margin-bottom:0; }
.forgot { font-size:.78rem; color:#10b981; text-decoration:none; font-weight:500; }
.forgot:hover { color:#059669; }

.inp {
  width:100%; padding:.75rem 1rem;
  background:#f8fafc;
  border:1.5px solid #e2e8f0;
  border-radius:10px; color:#333; font-size:.93rem; outline:none;
  transition:border-color .2s, background .2s, box-shadow .2s;
}
.inp::placeholder { color:#94a3b8; }
.inp:focus { border-color:#10b981; background:#fff; box-shadow:0 0 0 3px rgba(16,185,129,.1); }
.inp.err { border-color:#ef4444; }

.pw { position:relative; }
.pw .inp { padding-right:2.75rem; }
.eye { position:absolute; right:.85rem; top:50%; transform:translateY(-50%); background:none; border:none; padding:0; color:#94a3b8; cursor:pointer; }
.eye:hover { color:#10b981; }

.fe { font-size:.74rem; color:#ef4444; display:block; margin-top:.25rem; }
.err-box { background:#fee2e2; border:1px solid #fca5a5; color:#dc2626; padding:.7rem .9rem; border-radius:10px; font-size:.85rem; margin-bottom:1.25rem; }

/* button */
.login-btn {
  width:100%; padding:.85rem;
  background:#10b981; color:#fff; border:none; border-radius:10px;
  font-size:.97rem; font-weight:600; cursor:pointer; margin-top:.5rem;
  transition:background .2s, transform .2s, box-shadow .2s;
  display:flex; align-items:center; justify-content:center;
}
.login-btn:hover:not(:disabled) { background:#059669; transform:translateY(-2px); box-shadow:0 6px 20px rgba(16,185,129,.3); }
.login-btn:disabled { opacity:.5; cursor:not-allowed; }
.spin { width:17px; height:17px; border-radius:50%; border:2px solid rgba(255,255,255,.35); border-top-color:#fff; animation:sp .6s linear infinite; }
@keyframes sp { to { transform:rotate(360deg); } }

.reg { text-align:center; font-size:.85rem; color:#666; margin-top:1.25rem; }
.reg a { color:#10b981; font-weight:600; text-decoration:none; }
.reg a:hover { color:#059669; }

.div { display:flex; align-items:center; gap:1rem; color:#94a3b8; font-size:.78rem; margin:1.5rem 0; }
.div::before, .div::after { content:''; flex:1; height:1px; background:#e2e8f0; }

.socs { display:grid; grid-template-columns:1fr; gap:.75rem; }
.soc {
  display:flex; align-items:center; justify-content:center; gap:.6rem;
  padding:.7rem; border:1.5px solid #e2e8f0;
  border-radius:10px; background:#fff;
  color:#333; font-size:.88rem; font-weight:500;
  cursor:pointer; transition:all .2s;
}
.soc:hover { background:#f8fafc; border-color:#cbd5e1; transform:translateY(-2px); }

.card-footer { font-size:.72rem; color:#94a3b8; margin-top:1.5rem; text-align:center; }
</style>
