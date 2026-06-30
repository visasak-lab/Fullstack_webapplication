<template>
  <div class="about-page">

    <!-- Hero -->
    <div class="page-hero">
      <div class="container hero-content">
        <img src="/logo.jpg" alt="FreshMarket" class="hero-logo" />
        <div class="hero-text">
          <h1>About FreshMarket</h1>
          <p>We're on a mission to bring fresh, quality produce to your doorstep.</p>
        </div>
      </div>
    </div>

    <div class="container page-body">

      <!-- Our Story -->
      <section class="section">
        <div class="section-grid">
          <div class="section-text">
            <span class="label">Our Story</span>
            <h2>Fresh produce, delivered to you</h2>
            <p>
              FreshMarket started in 2024 with a simple idea: make fresh, quality fruits and vegetables
              accessible to everyone. We built a platform that connects you directly with local farmers
              — from farm to table in the freshest condition possible.
            </p>
            <p>
              Today we offer hundreds of fresh produce items, organic options, and seasonal favorites —
              all backed by our commitment to freshness, quality, and customer satisfaction.
            </p>
          </div>
          <div class="section-visual">
            <div class="visual-card">
              <span class="big-icon">🥬</span>
              <p>Trusted by thousands of customers</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Stats -->
      <section class="stats-section">
        <div class="stat-card">
          <span class="stat-num">500+</span>
          <span class="stat-label">Fresh Products</span>
        </div>
        <div class="stat-card">
          <span class="stat-num">10K+</span>
          <span class="stat-label">Happy Customers</span>
        </div>
        <div class="stat-card">
          <span class="stat-num">50+</span>
          <span class="stat-label">Local Farmers</span>
        </div>
        <div class="stat-card">
          <span class="stat-num">Same Day</span>
          <span class="stat-label">Delivery</span>
        </div>
      </section>

      <!-- Values -->
      <section class="section">
        <div class="section-header">
          <span class="label">What We Stand For</span>
          <h2>Our Values</h2>
        </div>
        <div class="values-grid">
          <div class="value-card">
            <span class="value-icon">🌱</span>
            <h3>Freshness</h3>
            <p>We source directly from local farms daily to ensure the freshest produce reaches your door.</p>
          </div>
          <div class="value-card">
            <span class="value-icon">🚚</span>
            <h3>Speed</h3>
            <p>Same-day delivery available. We respect your time and get fresh produce to you quickly.</p>
          </div>
          <div class="value-card">
            <span class="value-icon">🏆</span>
            <h3>Quality</h3>
            <p>Every item is hand-selected and quality-checked. We only sell produce we'd serve our own families.</p>
          </div>
          <div class="value-card">
            <span class="value-icon">🤝</span>
            <h3>Trust</h3>
            <p>Honest pricing, transparent sourcing, and satisfaction guaranteed. Fresh shopping the way it should be.</p>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="cta-section">
        <h2>Ready to start shopping?</h2>
        <p>Explore thousands of products and find exactly what you're looking for.</p>
        <div class="cta-btns">
          <RouterLink to="/products" class="btn btn-primary">Browse Products</RouterLink>
          <RouterLink to="/contact" class="btn btn-outline">Contact Us</RouterLink>
        </div>
      </section>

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

.section { margin-bottom: 4rem; }
.section-header { text-align: center; margin-bottom: 2.5rem; }

.label {
  display: inline-block; background: #d1fae5; color: #065f46;
  font-size: .8rem; font-weight: 700; text-transform: uppercase;
  letter-spacing: 1px; padding: .3rem .9rem; border-radius: 20px; margin-bottom: .75rem;
}
h2 { font-size: 1.9rem; font-weight: 800; color: #065f46; }

.section-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;
}
@media(max-width: 768px) { .section-grid { grid-template-columns: 1fr; } }

.section-text p { color: #555; line-height: 1.8; margin-top: 1rem; }

.visual-card {
  background: linear-gradient(135deg, #10b981, #065f46);
  border-radius: 20px; padding: 3rem; text-align: center;
}
.big-icon { font-size: 5rem; display: block; margin-bottom: 1rem; }
.visual-card p { color: rgba(255,255,255,.8); font-size: 1rem; }

/* Stats */
.stats-section {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem;
  margin-bottom: 4rem;
}
@media(max-width: 768px) { .stats-section { grid-template-columns: repeat(2, 1fr); } }

.stat-card {
  background: #fff; border: 1.5px solid var(--border); border-radius: 14px;
  padding: 2rem 1rem; text-align: center;
  box-shadow: 0 2px 12px rgba(0,0,0,.05);
}
.stat-num { display: block; font-size: 2.2rem; font-weight: 800; color: #10b981; }
.stat-label { font-size: .9rem; color: #666; font-weight: 500; }

/* Values */
.values-grid {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem;
}
@media(max-width: 900px) { .values-grid { grid-template-columns: repeat(2, 1fr); } }
@media(max-width: 500px) { .values-grid { grid-template-columns: 1fr; } }

.value-card {
  background: #fff; border: 1.5px solid var(--border); border-radius: 14px;
  padding: 1.75rem; text-align: center;
  transition: transform .2s, box-shadow .2s;
}
.value-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }
.value-icon { font-size: 2.2rem; display: block; margin-bottom: .75rem; }
.value-card h3 { font-size: 1rem; font-weight: 700; color: #065f46; margin-bottom: .5rem; }
.value-card p  { font-size: .88rem; color: #666; line-height: 1.6; }

/* CTA */
.cta-section {
  background: linear-gradient(135deg, #10b981 0%, #065f46 100%);
  border-radius: 20px; padding: 3rem; text-align: center; color: #fff;
}
.cta-section h2 { font-size: 1.9rem; font-weight: 800; color: #fff; margin-bottom: .5rem; }
.cta-section p  { color: rgba(255,255,255,.7); margin-bottom: 1.75rem; }
.cta-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
.btn { padding: .75rem 1.75rem; border-radius: 10px; font-weight: 700; font-size: .95rem; transition: all .2s; }
.btn-primary { background: #059669; color: #fff; border: 2px solid #059669; }
.btn-primary:hover { background: #047857; border-color: #047857; }
.btn-outline { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,.4); }
.btn-outline:hover { background: rgba(255,255,255,.1); border-color: #fff; }
</style>
