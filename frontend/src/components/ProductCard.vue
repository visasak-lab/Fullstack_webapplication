<script setup>
import { computed } from 'vue'

const props = defineProps({
  product: { type: Object, required: true },
  showRemove: { type: Boolean, default: false },
  isWishlisted: { type: Boolean, default: false },
})
defineEmits(['add-to-cart', 'remove', 'toggle-wishlist'])

const heartIcon = computed(() => {
  return props.isWishlisted ? '❤️' : '🤍'
})
</script>

<template>
  <div class="card">
    <RouterLink :to="`/products/${product.id}`" class="card-img-wrap">
      <img
        :src="product.primary_image_url || 'https://placehold.co/400x280/f1f1f1/aaa?text=No+Image'"
        :alt="product.name"
        class="card-img"
      />
      <span v-if="product.stock === 0" class="out-badge">Out of Stock</span>
    </RouterLink>

    <div class="card-body">
      <span class="card-cat">{{ product.category?.name ?? 'General' }}</span>
      <RouterLink :to="`/products/${product.id}`" class="card-name">{{ product.name }}</RouterLink>

      <div class="card-rating" v-if="product.average_rating">
        <span class="stars">
          <span
            v-for="n in 5" :key="n"
            :style="{ color: n <= Math.round(product.average_rating) ? '#f59e0b' : '#d1d5db' }"
          >★</span>
        </span>
        <span class="rating-val">{{ Number(product.average_rating).toFixed(1) }}</span>
      </div>

      <div class="card-footer">
        <span class="price">${{ Number(product.price).toFixed(2) }}</span>
        <div class="card-actions">
          <button
            class="btn-wishlist"
            @click.prevent="$emit('toggle-wishlist', product.id)"
            title="Add to wishlist"
          >
            {{ heartIcon }}
          </button>
          <button
            class="btn-cart"
            :disabled="product.stock === 0"
            @click.prevent="$emit('add-to-cart', product.id)"
            title="Add to cart"
          >
            🛒
          </button>
          <button
            v-if="showRemove"
            class="btn-remove"
            @click.prevent="$emit('remove', product.id)"
            title="Remove from wishlist"
          >
            ✕
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.card {
  background: var(--card-bg); border-radius: var(--radius);
  border: 1.5px solid var(--border); overflow: hidden;
  display: flex; flex-direction: column;
  transition: box-shadow .2s, transform .2s;
}
.card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); }

.card-img-wrap { position: relative; display: block; overflow: hidden; }
.card-img {
  width: 100%; height: 200px; object-fit: cover;
  transition: transform .3s;
}
.card:hover .card-img { transform: scale(1.04); }

.out-badge {
  position: absolute; top: .6rem; left: .6rem;
  background: #ef4444; color: #fff; font-size: .72rem;
  font-weight: 700; padding: .2rem .6rem; border-radius: 4px;
}

.card-body { padding: 1rem; display: flex; flex-direction: column; gap: .35rem; flex: 1; }
.card-cat { font-size: .75rem; font-weight: 600; color: var(--accent); text-transform: uppercase; letter-spacing: .5px; }
.card-name { font-size: .97rem; font-weight: 700; color: var(--text); line-height: 1.4; }
.card-name:hover { color: var(--accent); }

.card-rating { display: flex; align-items: center; gap: .35rem; }
.stars { font-size: .9rem; letter-spacing: 1px; }
.rating-val { font-size: .8rem; color: var(--text-muted); }

.card-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: .5rem; }
.price { font-size: 1.15rem; font-weight: 800; color: var(--primary); }

.card-actions { display: flex; gap: .4rem; }
.btn-wishlist {
  width: 36px; height: 36px; border-radius: 8px;
  background: #fff; color: var(--accent); border: 1.5px solid var(--border);
  font-size: 1rem; display: flex; align-items: center; justify-content: center;
  transition: all .2s;
}
.btn-wishlist:hover { background: var(--accent); color: #fff; border-color: var(--accent); }
.btn-cart {
  width: 36px; height: 36px; border-radius: 8px;
  background: var(--primary); color: #fff; border: none; font-size: 1rem;
  display: flex; align-items: center; justify-content: center;
  transition: background .2s;
}
.btn-cart:hover:not(:disabled) { background: var(--accent); }
.btn-cart:disabled { opacity: .4; cursor: not-allowed; }
.btn-remove {
  width: 36px; height: 36px; border-radius: 8px;
  background: #fef2f2; color: var(--accent); border: 1.5px solid #fecaca;
  font-size: .9rem; display: flex; align-items: center; justify-content: center;
  transition: all .2s;
}
.btn-remove:hover { background: var(--accent); color: #fff; }
</style>
