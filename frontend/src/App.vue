<template>
    <main class="page">
        <header class="hero">
            <div class="hero__content">
                <p class="eyebrow">PHP / JS test task</p>
                <h1>Car Availability Checker</h1>
                <p class="lead">
                    Find how many days each car was free in a selected month.
                    A car is free when it does not stay occupied for 9 or more continuous hours
                    between 09:00 and 21:00.
                </p>
            </div>

            <div class="hero__panel">
                <div class="hero__metric">
                    <span>Working window</span>
                    <strong>09:00 - 21:00</strong>
                </div>
                <div class="hero__metric">
                    <span>Timezone</span>
                    <strong>UTC -2</strong>
                </div>
                <div class="hero__metric">
                    <span>Backend API</span>
                    <strong>/api/availability</strong>
                </div>
            </div>
        </header>


        <AvailabilityForm @search="loadAvailability" />

        <div v-if="loading" class="state state--loading">
            Loading...
        </div>

        <div v-else-if="error" class="state state--error">
            {{ error }}
        </div>

        <div v-else-if="demoMode" class="demo-banner">
            Demo data is shown because the backend API is not connected yet.
        </div>

        <AvailabilityTable
            v-if="cars.length"
            :cars="cars"
            :meta="meta"
        />

        <div v-else-if="!loading && !error" class="state">
            No cars found for the selected period.
        </div>
    </main>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import http from './api/http'
import AvailabilityForm from './components/AvailabilityForm.vue'
import AvailabilityTable from './components/AvailabilityTable.vue'
import { getDemoAvailability } from './mock/demoAvailability'

const loading = ref(false)
const error = ref('')
const demoMode = ref(false)
const cars = ref([])
const meta = ref(null)

async function loadAvailability(filters) {
    loading.value = true
    error.value = ''

    try {
        const { data } = await http.get('/availability', {
            params: filters,
        })

        cars.value = data

        meta.value = {
            year: filters.year,
            month: filters.month,
            days_in_month: new Date(
                filters.year,
                filters.month,
                0
            ).getDate(),
        }

        demoMode.value = false
    } catch (e) {
        if (e?.response) {
            error.value = e.response.data?.message || 'Failed to load availability data.'
            cars.value = []
            meta.value = null
            demoMode.value = false
        } else {
            error.value = 'Failed to load availability data.'
            cars.value = []
            meta.value = null
        }
    } finally {
        loading.value = false
    }
}

onMounted(() => {
    const now = new Date()
    loadAvailability({
        year: now.getFullYear(),
        month: now.getMonth() + 1,
    })
})
</script>

<style scoped>
.page {
    max-width: 1240px;
    margin: 0 auto;
    padding: 30px 20px 64px;
}

.hero {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}

.hero__content,
.hero__panel {
    padding: 22px;
    border-radius: 22px;
    border: 1px solid rgba(168, 85, 247, 0.22);
    background:
        linear-gradient(180deg, rgba(17, 24, 39, 0.96), rgba(15, 23, 42, 0.92));
    box-shadow: 0 18px 42px rgba(2, 6, 23, 0.32);
}

.eyebrow {
    margin: 0 0 6px;
    text-transform: uppercase;
    letter-spacing: 0.2em;
    font-size: 0.76rem;
    font-weight: 800;
    color: #c084fc;
}

h1 {
    margin: 0 0 12px;
    font-size: clamp(2rem, 4vw, 3.4rem);
    line-height: 1.05;
    color: #f8fafc;
}

.lead {
    margin: 0;
    max-width: 70ch;
    color: #cbd5e1;
    font-size: 1.04rem;
}

.hero__panel {
    display: grid;
    gap: 12px;
    align-content: start;
}

.hero__metric {
    display: grid;
    gap: 4px;
    padding: 14px 16px;
    border-radius: 16px;
    background: rgba(168, 85, 247, 0.08);
    border: 1px solid rgba(168, 85, 247, 0.18);
}

.hero__metric span {
    color: #cbd5e1;
    font-size: 0.88rem;
}

.hero__metric strong {
    color: #f5d0fe;
    font-size: 1.04rem;
}

.state,
.demo-banner {
    margin-top: 18px;
    padding: 14px 16px;
    border-radius: 16px;
    border: 1px solid rgba(168, 85, 247, 0.18);
    background: rgba(15, 23, 42, 0.86);
    color: #e5e7eb;
}

.state--loading {
    color: #e9d5ff;
}

.state--error {
    border-color: rgba(239, 68, 68, 0.25);
    background: rgba(69, 10, 10, 0.55);
    color: #fecaca;
}

.demo-banner {
    border-color: rgba(168, 85, 247, 0.28);
    background: rgba(91, 33, 182, 0.18);
    color: #f3e8ff;
}

@media (max-width: 960px) {
    .hero {
        grid-template-columns: 1fr;
    }
}
</style>
