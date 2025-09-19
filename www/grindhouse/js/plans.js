document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('plansTableBody');
    const form = document.getElementById('planForm');
    const addBtn = document.getElementById('addPlanBtn');
    const modal = document.getElementById('planModal');

    async function fetchPlans() {
        try {
            const response = await fetch('api/plans_api.php');
            const plans = await response.json();
            renderPlans(plans);
        } catch (error) {
            console.error('Error fetching plans:', error);
        }
    }

    function renderPlans(plans) {
        tableBody.innerHTML = '';
        plans.forEach(plan => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${plan.id}</td>
                <td>${plan.name}</td>
                <td>${plan.duration_months}</td>
                <td>${plan.price_bdt} BDT</td>
                <td>
                    <button class="btn btn-sm edit-btn" data-id="${plan.id}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="${plan.id}">Delete</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }

    function resetForm() {
        form.reset();
        document.getElementById('planId').value = '';
    }

    addBtn.addEventListener('click', () => {
        resetForm();
        showModal('planModal');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const planId = document.getElementById('planId').value;
        const plan = {
            name: document.getElementById('name').value,
            duration_months: document.getElementById('duration_months').value,
            price_bdt: document.getElementById('price_bdt').value,
            description: document.getElementById('description').value,
            status: document.getElementById('status').value
        };

        if (planId) {
            plan.id = planId;
            await fetch('api/plans_api.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(plan)
            });
        } else {
            await fetch('api/plans_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(plan)
            });
        }
        hideModal('planModal');
        fetchPlans();
    });

    tableBody.addEventListener('click', async (e) => {
        if (e.target.classList.contains('delete-btn')) {
            if (confirm('Are you sure you want to delete this plan?')) {
                const id = e.target.getAttribute('data-id');
                await fetch(`api/plans_api.php?id=${id}`, { method: 'DELETE' });
                fetchPlans();
            }
        } else if (e.target.classList.contains('edit-btn')) {
            const id = e.target.getAttribute('data-id');
            const response = await fetch('api/plans_api.php');
            const plans = await response.json();
            const plan = plans.find(p => p.id == id);
            document.getElementById('planId').value = plan.id;
            document.getElementById('name').value = plan.name;
            document.getElementById('duration_months').value = plan.duration_months;
            document.getElementById('price_bdt').value = plan.price_bdt;
            document.getElementById('description').value = plan.description;
            document.getElementById('status').value = plan.status;
            showModal('planModal');
        }
    });

    fetchPlans();
});