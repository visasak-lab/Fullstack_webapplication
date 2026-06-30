<script setup>
import { ref, reactive } from 'vue'
import axios from 'axios'

const form = reactive({ name: '', email: '', subject: '', message: '' })
const errors = ref({})
const submitted = ref(false)
const loading = ref(false)

function validate() {
  errors.value = {}
  if (!form.name.trim())    errors.value.name    = 'Name is required'
  if (!form.email.trim())   errors.value.email   = 'Email is required'
  else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email))
    errors.value.email = 'Enter a valid email'
  if (!form.subject.trim()) errors.value.subject = 'Subject is required'
  if (!form.message.trim()) errors.value.message = 'Message is required'
  return Object.keys(errors.value).length === 0
}

async function submit() {
  if (!validate()) return
  loading.value = true
  try {
    await axios.post('http://localhost:8000/api/contact', form)
    loading.value = false
    submitted.value = true
    form.name = form.email = form.subject = form.message = ''
  } catch (err) {
    loading.value = false
    if (err.response?.data?.errors) {
      errors.value = err.response.data.errors
    } else {
      alert('Failed to send message. Please try again.')
    }
  }
}
</script>

<template>
  <div class="contact-page">

    <!-- Hero -->
    <div class="page-hero">
      <div class="container hero-content">
        <img src="/logo.jpg" alt="FreshMarket" class="hero-logo" />
        <div class="hero-text">
          <h1>Contact FreshMarket</h1>
          <p>We'd love to hear from you. Send us a message and we'll respond within 24 hours.</p>
        </div>
      </div>
    </div>

    <div class="container page-body">
      <div class="contact-grid">

        <!-- Info cards -->
        <div class="info-col">
          <div class="info-card">
            <span class="info-icon">📧</span>
            <h3>Email Us</h3>
            <p>support@shopzone.com</p>
            <p class="muted">We reply within 24 hours</p>
          </div>
          <div class="info-card">
            <span class="info-icon">📞</span>
            <h3>Call Us</h3>
            <p>+1 (555) 123-4567</p>
            <p class="muted">Mon–Fri, 9am–6pm</p>
          </div>
          <div class="info-card">
            <span class="info-icon">📍</span>
            <h3>Visit Us</h3>
            <p>123 Shop Street</p>
            <p class="muted">New York, NY 10001</p>
          </div>
          <div class="info-card">
            <span class="info-icon">💬</span>
            <h3>Live Chat</h3>
            <p>Available on our site</p>
            <p class="muted">Daily, 8am–10pm</p>
          </div>
        </div>

        <!-- Form -->
        <div class="form-col">
          <div class="form-card">
            <h2>Send a Message</h2>
            <p class="form-subtitle">Fill in the form below and we'll get back to you as soon as possible.</p>

            <!-- Success state -->
            <div v-if="submitted" class="success-msg">
              <span class="success-icon">✅</span>
              <h3>Message Sent!</h3>
              <p>Thank you for reaching out. We'll get back to you within 24 hours.</p>
              <button class="btn-send" @click="submitted = false">Send Another Message</button>
            </div>

            <!-- Form -->
            <form v-else @submit.prevent="submit" class="contact-form" novalidate>
              <div class="row-2">
                <div class="field">
                  <label>Full Name *</label>
                  <input v-model="form.name" type="text" placeholder="Your name" class="input" :class="{ err: errors.name }" />
                  <span v-if="errors.name" class="field-error">{{ errors.name }}</span>
                </div>
                <div class="field">
                  <label>Email Address *</label>
                  <input v-model="form.email" type="email" placeholder="you@example.com" class="input" :class="{ err: errors.email }" />
                  <span v-if="errors.email" class="field-error">{{ errors.email }}</span>
                </div>
              </div>

              <div class="field">
                <label>Subject *</label>
                <input v-model="form.subject" type="text" placeholder="How can we help?" class="input" :class="{ err: errors.subject }" />
                <span v-if="errors.subject" class="field-error">{{ errors.subject }}</span>
              </div>

              <div class="field">
                <label>Message *</label>
                <textarea v-model="form.message" rows="5" placeholder="Write your message here..." class="input textarea" :class="{ err: errors.message }"></textarea>
                <span v-if="errors.message" class="field-error">{{ errors.message }}</span>
              </div>

              <button type="submit" class="btn-send" :disabled="loading">
                <span v-if="loading" class="spinner"></span>
                <span v-else>Send Message →</span>
              </button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<style scoped>
.page-hero {
  background: linear-gradient(135deg, #10b981 0%, #065f46 100%);
  padding: 3rem 0 2.5rem; margin-bottom: 3rem;
}
.hero-content {
  display: flex; align-items: center; justify-content: center; gap: 1.5rem;
}
.hero-logo {
  width: 60px; height: 60px; border-radius: 50%; object-fit: cover;
}
.hero-text { text-align: left; }
.page-hero h1 { font-size: 2.5rem; font-weight: 800; color: #fff; margin-bottom: .5rem; }
.page-hero p  { color: rgba(255,255,255,.7); font-size: 1.1rem; }

.page-body { padding-bottom: 4rem; }

.contact-grid {
  display: grid; grid-template-columns: 300px 1fr; gap: 2rem; align-items: start;
}
@media(max-width: 900px) { .contact-grid { grid-template-columns: 1fr; } }

/* Info cards */
.info-col { display: flex; flex-direction: column; gap: 1rem; }
.info-card {
  background: #fff; border: 1.5px solid var(--border); border-radius: 14px;
  padding: 1.25rem 1.5rem;
}
.info-icon { font-size: 1.75rem; display: block; margin-bottom: .5rem; }
.info-card h3 { font-size: .95rem; font-weight: 700; color: #065f46; margin-bottom: .3rem; }
.info-card p  { font-size: .88rem; color: #444; }
.muted { color: #aaa !important; font-size: .8rem !important; margin-top: .15rem; }

/* Form card */
.form-card {
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 16px; padding: 2rem;
}
.form-card h2 { font-size: 1.5rem; font-weight: 800; color: #065f46; margin-bottom: .3rem; }
.form-subtitle { color: #888; font-size: .9rem; margin-bottom: 1.75rem; }

.contact-form { display: flex; flex-direction: column; gap: 1.1rem; }
.row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
@media(max-width: 600px) { .row-2 { grid-template-columns: 1fr; } }

.field { display: flex; flex-direction: column; gap: .35rem; }
label { font-size: .85rem; font-weight: 600; color: #444; }
.input {
  padding: .75rem 1rem; border: 1.5px solid var(--border); border-radius: 10px;
  font-size: .95rem; background: #fafafa; transition: border-color .2s;
}
.input:focus { outline: none; border-color: #10b981; background: #fff; }
.err { border-color: #ef4444 !important; }
.textarea { resize: vertical; min-height: 120px; font-family: inherit; }
.field-error { color: #ef4444; font-size: .8rem; }

.btn-send {
  padding: .85rem 1.5rem; background: #10b981; color: #fff;
  border: none; border-radius: 10px; font-size: 1rem; font-weight: 700;
  cursor: pointer; transition: background .2s; display: flex; align-items: center;
  justify-content: center; gap: .5rem;
}
.btn-send:hover:not(:disabled) { background: #059669; }
.btn-send:disabled { opacity: .5; cursor: not-allowed; }

.spinner {
  width: 16px; height: 16px; border-radius: 50%;
  border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
  animation: spin .6s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Success */
.success-msg {
  text-align: center; padding: 2.5rem 1rem;
}
.success-icon { font-size: 3rem; display: block; margin-bottom: 1rem; }
.success-msg h3 { font-size: 1.4rem; font-weight: 800; color: #065f46; margin-bottom: .5rem; }
.success-msg p { color: #666; margin-bottom: 1.5rem; }
</style>
