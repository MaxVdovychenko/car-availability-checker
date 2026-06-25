<template>
    <section class="table-card">
        <div class="table-card__head">
            <div>
                <p class="table-card__eyebrow">Results</p>
                <h2 class="table-card__title">Availability by car</h2>
            </div>

            <div v-if="meta" class="meta-chip">
                {{ monthLabel }} {{ meta.year }} · {{ meta.days_in_month }} days
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Car ID</th>
                    <th>Registration</th>
                    <th>Free</th>
                    <th>Service</th>
                    <th>Busy</th>
                    <th>All</th>
                </tr>
                </thead>

                <tbody>
                <tr v-for="car in cars" :key="car.car_id">
                    <td>{{ car.car_id }}</td>
                    <td>{{ car.registration_number }}</td>

                    <td>
        <span class="badge badge--free">
            {{ car.free }}
        </span>
                    </td>

                    <td>
        <span class="badge badge--service">
            {{ car.service }}
        </span>
                    </td>

                    <td>
        <span class="badge badge--busy">
            {{ car.busy }}
        </span>
                    </td>

                    <td>{{ car.all }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    cars: {
        type: Array,
        default: () => [],
    },
    meta: {
        type: Object,
        default: null,
    },
})

const monthLabel = computed(() => {
    if (!props.meta?.month) return ''
    return new Date(props.meta.year, props.meta.month - 1, 1).toLocaleString('en-US', {
        month: 'long',
    })
})
</script>

<style scoped>
.table-card {
    margin-top: 18px;
    padding: 18px;
    border-radius: 20px;
    border: 1px solid rgba(168, 85, 247, 0.22);
    background: rgba(15, 23, 42, 0.92);
    box-shadow: 0 18px 42px rgba(2, 6, 23, 0.32);
}

.table-card__head {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 16px;
}

.table-card__eyebrow {
    margin: 0 0 4px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #c084fc;
}

.table-card__title {
    margin: 0;
    font-size: 1.25rem;
    color: #f8fafc;
}

.meta-chip {
    padding: 10px 14px;
    border-radius: 999px;
    background: rgba(168, 85, 247, 0.12);
    border: 1px solid rgba(168, 85, 247, 0.22);
    color: #f5d0fe;
    font-weight: 700;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 860px;
    border-collapse: collapse;
}

th,
td {
    padding: 12px 14px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.12);
    text-align: left;
    vertical-align: middle;
}

th {
    color: #e5e7eb;
    background: rgba(255, 255, 255, 0.02);
    font-size: 0.92rem;
}

td {
    color: #cbd5e1;
}

.name {
    min-width: 320px;
}

.badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 800;
}

.badge--free {
    background: rgba(34, 197, 94, 0.16);
    color: #86efac;
}

.badge--service {
    background: rgba(168, 85, 247, 0.16);
    color: #d8b4fe;
}

.badge--busy {
    background: rgba(239, 68, 68, 0.16);
    color: #fca5a5;
}
</style>
