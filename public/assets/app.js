document.addEventListener('DOMContentLoaded', () => {
    const lgaSelect = document.querySelector('#lga_id');
    const wardSelect = document.querySelector('#ward_uniqueid');

    if (!lgaSelect || !wardSelect) return;

    lgaSelect.addEventListener('change', async () => {
        const lgaId = lgaSelect.value;
        wardSelect.innerHTML = '<option value="">Loading wards...</option>';

        if (!lgaId) {
            wardSelect.innerHTML = '<option value="">Choose an LGA first</option>';
            return;
        }

        try {
            const response = await fetch(`${lgaSelect.dataset.wardUrl}&lga=${encodeURIComponent(lgaId)}`);
            if (!response.ok) throw new Error('Unable to load wards');
            const wards = await response.json();

            wardSelect.innerHTML = '<option value="">Select a ward</option>';
            wards.forEach((ward) => {
                const option = document.createElement('option');
                option.value = ward.uniqueid;
                option.textContent = ward.ward_name;
                wardSelect.appendChild(option);
            });

            if (wards.length === 0) {
                wardSelect.innerHTML = '<option value="">No wards found for this LGA</option>';
            }
        } catch (error) {
            wardSelect.innerHTML = '<option value="">Could not load wards</option>';
        }
    });
});
