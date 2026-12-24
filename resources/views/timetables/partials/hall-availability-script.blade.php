@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const daySelect = document.querySelector('select[name="day_id"]');
    const hallSelect = document.querySelector('select[name="hall_id"]');
    const timeFromInput = document.querySelector('input[name="time_from"]');
    const timeToInput = document.querySelector('input[name="time_to"]');
    const statusEl = document.getElementById('hall-availability-status');
    const ignoreId = @json($ignoreId ?? null);

    if (!daySelect || !hallSelect || !timeFromInput || !timeToInput || !statusEl) {
        return;
    }

    async function refreshHallAvailability() {
        const dayId = daySelect.value;
        const timeFrom = timeFromInput.value;
        const timeTo = timeToInput.value;

        if (!dayId || !timeFrom || !timeTo || timeTo <= timeFrom) {
            statusEl.textContent = 'Select a day and valid time range to check hall availability.';
            statusEl.className = 'form-text text-muted mb-2';
            return;
        }

        const params = new URLSearchParams({
            day_id: dayId,
            time_from: timeFrom,
            time_to: timeTo,
        });
        if (ignoreId) {
            params.append('ignore_id', ignoreId);
        }

        try {
            const response = await fetch(`{{ route('timetables.available-halls') }}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
            });
            if (!response.ok) {
                return;
            }

            const data = await response.json();
            const halls = data.halls || [];
            const availableCount = halls.filter(h => h.is_available).length;
            let selectedOccupied = null;

            halls.forEach(hall => {
                const option = hallSelect.querySelector(`option[value="${hall.id}"]`);
                if (!option) return;

                if (hall.is_available) {
                    option.textContent = `${hall.name} (Available)`;
                } else {
                    option.textContent = `${hall.name} (Occupied: ${hall.occupied_by})`;
                    if (String(hallSelect.value) === String(hall.id)) {
                        selectedOccupied = hall;
                    }
                }
            });

            if (selectedOccupied) {
                statusEl.textContent = `Warning: ${selectedOccupied.name} is already occupied by ${selectedOccupied.occupied_by}. (${availableCount} of ${halls.length} halls free)`;
                statusEl.className = 'form-text text-danger font-weight-bold mb-2';
            } else {
                statusEl.textContent = `${availableCount} of ${halls.length} halls available for this time slot.`;
                statusEl.className = 'form-text text-success mb-2';
            }
        } catch (e) {
            // Silently keep existing options if network request fails
        }
    }

    [daySelect, timeFromInput, timeToInput, hallSelect].forEach(el => {
        el.addEventListener('change', refreshHallAvailability);
    });

    refreshHallAvailability();
});
</script>
@endpush
