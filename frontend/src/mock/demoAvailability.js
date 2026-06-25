const demoCars = [
    {
        car_id: 3714,
        name: 'Rolls Royce Dawn, Exclusive 3-color interior',
        year: '2019',
        number: 'S53259',
        free: 17,
        service: 0,
        busy: 14,
    },
    {
        car_id: 3715,
        name: 'Mercedes S500',
        year: '2021',
        number: 'R63978',
        free: 21,
        service: 2,
        busy: 8,
    },
    {
        car_id: 3720,
        name: 'BMW X7 M50i',
        year: '2021',
        number: 'O36960',
        free: 18,
        service: 2,
        busy: 11,
    },
    {
        car_id: 3754,
        name: 'Lamborghini Huracan Spyder',
        year: '2018',
        number: 'T38939',
        free: 12,
        service: 2,
        busy: 17,
    },
    {
        car_id: 5122,
        name: 'Ferrari F8 Tributo Spyder',
        year: '2023',
        number: 'V95484',
        free: 15,
        service: 1,
        busy: 15,
    },
    {
        car_id: 5191,
        name: 'Audi RS7',
        year: '2023',
        number: 'R52193',
        free: 19,
        service: 0,
        busy: 12,
    },
]

export function getDemoAvailability(year, month) {
    const daysInMonth = new Date(year, month, 0).getDate()
    const scale = daysInMonth / 31

    const cars = demoCars.map((car) => {
        let free = Math.round(car.free * scale)
        let service = Math.round(car.service * scale)

        if (free + service > daysInMonth) {
            service = Math.min(service, daysInMonth)
            free = Math.max(daysInMonth - service, 0)
        }

        const busy = Math.max(daysInMonth - free - service, 0)

        return {
            ...car,
            free,
            service,
            busy,
            all: daysInMonth,
        }
    })

    return {
        year,
        month,
        days_in_month: daysInMonth,
        cars,
    }
}
