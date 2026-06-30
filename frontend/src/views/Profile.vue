<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import api from '@/api/axios'

const auth = useAuthStore()

const name   = ref('')
const email  = ref('')
const avatarFile    = ref(null)
const avatarPreview = ref('')
const profileErrors  = ref({})
const profileMsg     = ref({ text: '', type: '' })
const profileLoading = ref(false)

const curPwd  = ref('')
const newPwd  = ref('')
const pwdErrors  = ref({})
const pwdMsg     = ref({ text: '', type: '' })
const pwdLoading = ref(false)

onMounted(async () => {
  await auth.fetchProfile()
  name.value  = auth.user?.name  ?? ''
  email.value = auth.user?.email ?? ''
  avatarPreview.value = auth.user?.avatar_url ?? ''
})

function onAvatarChange(e) {
  const file = e.target.files[0]
  if (!file) return
  avatarFile.value = file
  avatarPreview.value = URL.createObjectURL(file)
}

async function updateProfile() {
  profileErrors.value = {}
  profileMsg.value    = { text: '', type: '' }
  profileLoading.value = true
  try {
    const form = new FormData()
    form.append('name', name.value)
    form.append('email', email.value)
    if (avatarFile.value) {
      form.append('avatar', avatarFile.value)
    }
    // FormData needs _method spoofing since axios sends PUT as POST with FormData
    form.append('_method', 'PUT')

    const { data } = await api.post('/profile', form, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    
    // Update auth store instantly with new user data
    auth.updateUser(data.data)
    
    avatarFile.value = null
    avatarPreview.value = auth.user?.avatar_url ?? ''
    profileMsg.value = { text: '✓ Profile updated successfully!', type: 'success' }
  } catch (err) {
    profileErrors.value = err.errors ?? {}
    profileMsg.value    = { text: err.message, type: 'error' }
  } finally {
    profileLoading.value = false
  }
}

async function changePassword() {
  pwdErrors.value  = {}
  pwdMsg.value     = { text: '', type: '' }
  pwdLoading.value = true
  try {
    await api.post('/profile/change-password', {
      current_password:      curPwd.value,
      password:              newPwd.value,
      password_confirmation: newPwd.value,
    })
    pwdMsg.value = { text: '✓ Password changed successfully!', type: 'success' }
    curPwd.value = ''
    newPwd.value = ''
  } catch (err) {
    pwdErrors.value = err.errors ?? {}
    pwdMsg.value    = { text: err.message, type: 'error' }
  } finally {
    pwdLoading.value = false
  }
}
</script>

<template>
  <div class="profile-page">
    <div class="page-hero">
      <div class="container hero-inner">

        <!-- Avatar with upload overlay -->
        <label class="avatar-wrap" title="Click to change photo">
          <img
            v-if="avatarPreview"
            :src="avatarPreview"
            class="avatar avatar-img"
            alt="Profile photo"
          />
          <div v-else class="avatar avatar-initials">
            {{ auth.user?.name?.charAt(0)?.toUpperCase() ?? '?' }}
          </div>
          <div class="avatar-overlay">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
              <circle cx="12" cy="13" r="4"/>
            </svg>
            <span>Change</span>
          </div>
          <input type="file" accept="image/jpg,image/jpeg,image/png,image/webp" class="avatar-input" @change="onAvatarChange" />
        </label>

        <div>
          <h1>{{ auth.user?.name }}</h1>
          <p>{{ auth.user?.email }}</p>
          <p v-if="avatarFile" class="avatar-hint">📎 {{ avatarFile.name }} — save to apply</p>
        </div>
      </div>
    </div>

    <div class="container page-body">
      <div class="profile-grid">

        <!-- Account Details -->
        <section class="profile-card">
          <div class="card-header">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <h2>Account Details</h2>
          </div>

          <form @submit.prevent="updateProfile" class="profile-form">
            <div class="field">
              <label for="name">Full Name</label>
              <input id="name" v-model="name" type="text" class="input" :class="{ 'input-err': profileErrors.name }" />
              <span v-if="profileErrors.name" class="field-error">{{ profileErrors.name[0] }}</span>
            </div>
            <div class="field">
              <label for="email">Email Address</label>
              <input id="email" v-model="email" type="email" class="input" :class="{ 'input-err': profileErrors.email }" />
              <span v-if="profileErrors.email" class="field-error">{{ profileErrors.email[0] }}</span>
            </div>
            <div v-if="avatarFile" class="field">
              <label>Profile Photo</label>
              <div class="avatar-preview-row">
                <img :src="avatarPreview" class="avatar-preview-thumb" alt="preview" />
                <span class="avatar-filename">{{ avatarFile.name }}</span>
                <button type="button" class="avatar-remove" @click="avatarFile=null; avatarPreview=auth.user?.avatar_url??''">✕ Remove</button>
              </div>
            </div>

            <p v-if="profileMsg.text" :class="profileMsg.type === 'success' ? 'msg-success' : 'msg-error'">
              {{ profileMsg.text }}
            </p>

            <button type="submit" class="btn-save" :disabled="profileLoading">
              <span v-if="profileLoading" class="btn-spinner"></span>
              <span v-else>Save Changes</span>
            </button>
          </form>
        </section>

        <!-- Change Password -->
        <section class="profile-card">
          <div class="card-header">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <h2>Change Password</h2>
          </div>

          <form @submit.prevent="changePassword" class="profile-form">
            <div class="field">
              <label for="cur-pwd">Current Password</label>
              <input id="cur-pwd" v-model="curPwd" type="password" class="input" :class="{ 'input-err': pwdErrors.current_password }" placeholder="Enter current password" />
              <span v-if="pwdErrors.current_password" class="field-error">{{ pwdErrors.current_password[0] }}</span>
            </div>
            <div class="field">
              <label for="new-pwd">New Password <span class="hint">(min. 8 characters)</span></label>
              <input id="new-pwd" v-model="newPwd" type="password" class="input" :class="{ 'input-err': pwdErrors.password }" placeholder="Enter new password" />
              <span v-if="pwdErrors.password" class="field-error">{{ pwdErrors.password[0] }}</span>
            </div>

            <p v-if="pwdMsg.text" :class="pwdMsg.type === 'success' ? 'msg-success' : 'msg-error'">
              {{ pwdMsg.text }}
            </p>

            <button type="submit" class="btn-save" :disabled="pwdLoading">
              <span v-if="pwdLoading" class="btn-spinner"></span>
              <span v-else>Update Password</span>
            </button>
          </form>
        </section>

        <!-- Quick links -->
        <section class="profile-card links-card">
          <div class="card-header">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <h2>Quick Links</h2>
          </div>
          <div class="quick-links">
            <RouterLink to="/orders" class="quick-link">
              <span class="ql-icon">📋</span>
              <div><strong>My Orders</strong><p>Track and view your orders</p></div>
              <span class="ql-arrow">→</span>
            </RouterLink>
            <RouterLink to="/wishlist" class="quick-link">
              <span class="ql-icon">❤️</span>
              <div><strong>Wishlist</strong><p>Your saved products</p></div>
              <span class="ql-arrow">→</span>
            </RouterLink>
            <RouterLink to="/cart" class="quick-link">
              <span class="ql-icon">🛒</span>
              <div><strong>Cart</strong><p>Items ready to checkout</p></div>
              <span class="ql-arrow">→</span>
            </RouterLink>
          </div>
        </section>

      </div>
    </div>
  </div>
</template>

<style scoped>
/* Hero */
.page-hero {
  background: linear-gradient(135deg, #10b981 0%, #065f46 100%);
  padding: 2.5rem 0 2rem; margin-bottom: 2rem;
}
.hero-inner { display: flex; align-items: center; gap: 1.5rem; }

/* Avatar */
.avatar-wrap {
  position: relative; flex-shrink: 0; cursor: pointer;
  border-radius: 50%; display: block;
}
.avatar {
  width: 80px; height: 80px; border-radius: 50%;
  border: 3px solid rgba(255,255,255,.4);
  display: flex; align-items: center; justify-content: center;
}
.avatar-initials {
  background: var(--accent); color: #fff;
  font-size: 1.8rem; font-weight: 800;
}
.avatar-img { object-fit: cover; }
.avatar-overlay {
  position: absolute; inset: 0; border-radius: 50%;
  background: rgba(0,0,0,.5); color: #fff;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  gap: 3px; opacity: 0; transition: opacity .2s;
  font-size: .7rem; font-weight: 600;
}
.avatar-wrap:hover .avatar-overlay { opacity: 1; }
.avatar-input { display: none; }
.avatar-hint { color: rgba(255,255,255,.7); font-size: .8rem; margin-top: .3rem; }

.page-hero h1 { font-size: 1.8rem; font-weight: 800; color: #fff; margin-bottom: .2rem; }
.page-hero p  { color: rgba(255,255,255,.65); font-size: .95rem; }

/* Body */
.page-body { padding-bottom: 3rem; }
.profile-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;
}
@media(max-width: 768px) { .profile-grid { grid-template-columns: 1fr; } }
.links-card { grid-column: span 2; }
@media(max-width: 768px) { .links-card { grid-column: span 1; } }

/* Card */
.profile-card {
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 14px; padding: 1.75rem;
}
.card-header {
  display: flex; align-items: center; gap: .6rem;
  margin-bottom: 1.5rem; color: var(--primary);
}
.card-header h2 { font-size: 1.05rem; font-weight: 700; }
.card-header svg { color: var(--accent); }

/* Form */
.profile-form { display: flex; flex-direction: column; gap: 1.1rem; }
.field { display: flex; flex-direction: column; gap: .3rem; }
label { font-size: .85rem; font-weight: 600; color: #444; }
.hint { font-weight: 400; color: #aaa; font-size: .78rem; }
.input {
  padding: .72rem 1rem; border: 1.5px solid var(--border); border-radius: 8px;
  font-size: .95rem; transition: border-color .2s; background: #fafafa;
}
.input:focus { outline: none; border-color: var(--accent); background: #fff; }
.input-err { border-color: #ef4444 !important; }
.field-error { color: #ef4444; font-size: .8rem; }

/* Avatar preview in form */
.avatar-preview-row {
  display: flex; align-items: center; gap: .75rem;
  padding: .6rem; background: #f8fafc; border-radius: 8px; border: 1.5px solid var(--border);
}
.avatar-preview-thumb {
  width: 40px; height: 40px; border-radius: 50%; object-fit: cover; flex-shrink: 0;
}
.avatar-filename { font-size: .82rem; color: #555; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.avatar-remove {
  font-size: .78rem; color: var(--accent); background: none; border: none;
  cursor: pointer; white-space: nowrap; font-weight: 600; padding: 0;
}

.msg-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: .6rem .9rem; border-radius: 8px; font-size: .88rem; }
.msg-error   { background: #fff0f2; border: 1px solid #fecdd3; color: #b91c1c; padding: .6rem .9rem; border-radius: 8px; font-size: .88rem; }

.btn-save {
  display: flex; align-items: center; justify-content: center; gap: .5rem;
  padding: .75rem; background: var(--primary); color: #fff;
  border: none; border-radius: 8px; font-size: .97rem; font-weight: 700;
  cursor: pointer; transition: background .2s; align-self: flex-start; min-width: 150px;
}
.btn-save:hover:not(:disabled) { background: var(--accent); }
.btn-save:disabled { opacity: .5; cursor: not-allowed; }

.btn-spinner {
  width: 16px; height: 16px; border-radius: 50%;
  border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
  animation: spin .6s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Quick links */
.quick-links { display: flex; flex-direction: column; gap: .75rem; }
.quick-link {
  display: flex; align-items: center; gap: 1rem;
  padding: .9rem 1rem; border: 1.5px solid var(--border);
  border-radius: 10px; transition: all .2s;
}
.quick-link:hover { border-color: var(--accent); background: #fff8f9; transform: translateX(4px); }
.ql-icon { font-size: 1.4rem; flex-shrink: 0; }
.quick-link div { flex: 1; }
.quick-link strong { font-size: .93rem; color: var(--primary); display: block; }
.quick-link p { font-size: .8rem; color: #aaa; margin: 0; }
.ql-arrow { color: #ccc; font-size: 1rem; }
</style>