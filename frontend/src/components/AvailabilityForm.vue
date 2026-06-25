<template>
    <form class="panel" @submit.prevent="submit">
        <div class="panel__top">
            <div>
                <p class="panel__eyebrow">Search period</p>
                <h2 class="panel__title">Choose month and year</h2>
            </div>

            <button class="button button--ghost" type="button" @click="setCurrentMonth">
                Current month
            </button>
        </div>

        <div class="grid">
            <label class="field">
                <span>Year</span>
                <input v-model.number="year" type="number" min="2000" max="2100" />
            </label>

            <label class="field">
                <span>Month</span>
                <select v-model.number="month">
                    <option v-for="item in months" :key="item.value" :value="item.value">
                        {{ item.label }}
                    </option>
                </select>
            </label>
        </div>

        <button class="button" type="submit">Calculate availability</button>
    </form>
</template>

<script setup>
import { ref } from 'vue'

const emit = defineEmits(['search'])

const now = new Date()
const year = ref(now.getFullYear())
const month = ref(now.getMonth() + 1)

const months = [
    { value: 1, label: 'January' },
    { value: 2, label: 'February' },
    { value: 3, label: 'March' },
    { value: 4, label: 'April' },
    { value: 5, label: 'May' },
    { value: 6, label: 'June' },
    { value: 7, label: 'July' },
    { value: 8, label: 'August' },
    { value: 9, label: 'September' },
    { value: 10, label: 'October' },
    { value: 11, label: 'November' },
    { value: 12, label: 'December' },
]

function setCurrentMonth() {
    const current = new Date()
    year.value = current.getFullYear()
    month.value = current.getMonth() + 1
}

function submit() {
    emit('search', {
        year: year.value,
        month: month.value,
    })
}
</script>

<style scoped>
.panel {
    padding: 18px;
    border-radius: 20px;
    border: 1px solid rgba(168, 85, 247, 0.22);
    background: rgba(15, 23, 42, 0.9);
    box-shadow: 0 18px 42px rgba(2, 6, 23, 0.32);
}

.panel__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}

.panel__eyebrow {
    margin: 0 0 4px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #c084fc;
}

.panel__title {
    margin: 0;
    font-size: 1.25rem;
    color: #f8fafc;
}

.grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 16px;
}

.field {
    display: grid;
    gap: 8px;
}

.field span {
    font-size: 0.9rem;
    font-weight: 700;
    color: #e5e7eb;
}

.field input,
.field select {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid rgba(168, 85, 247, 0.18);
    border-radius: 14px;
    background: rgba(3, 7, 18, 0.9);
    color: #f8fafc;
    outline: none;
}

.field input:focus,
.field select:focus {
    border-color: rgba(192, 132, 252, 0.8);
    box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.18);
}

.button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 18px;
    border: 0;
    border-radius: 14px;
    background: linear-gradient(135deg, #a855f7, #7c3aed);
    color: #fff;
    font-weight: 800;
    cursor: pointer;
    transition: transform 0.15s ease, opacity 0.15s ease;
}

.button:hover {
    transform: translateY(-1px);
    opacity: 0.96;
}

.button--ghost {
    background: rgba(168, 85, 247, 0.12);
    border: 1px solid rgba(168, 85, 247, 0.2);
    color: #f5d0fe;
}

@media (max-width: 640px) {
    .panel__top {
        flex-direction: column;
        align-items: stretch;
    }

    .grid {
        grid-template-columns: 1fr;
    }
}
</style>
