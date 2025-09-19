document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('equipmentTableBody');
    const form = document.getElementById('equipmentForm');
    const addBtn = document.getElementById('addEquipmentBtn');
    const modal = document.getElementById('equipmentModal');

    async function fetchEquipment() {
        try {
            const response = await fetch('api/equipment_api.php');
            const equipment = await response.json();
            renderEquipment(equipment);
        } catch (error) {
            console.error('Error fetching equipment:', error);
        }
    }

    function renderEquipment(equipment) {
        tableBody.innerHTML = '';
        equipment.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.id}</td>
                <td>${item.name}</td>
                <td>${item.status}</td>
                <td>${item.purchase_date}</td>
                <td>${item.cost} BDT</td>
                <td>
                    <button class="btn btn-sm edit-btn" data-id="${item.id}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="${item.id}">Delete</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }

    function resetForm() {
        form.reset();
        document.getElementById('equipmentId').value = '';
    }

    addBtn.addEventListener('click', () => {
        resetForm();
        showModal('equipmentModal');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const equipmentId = document.getElementById('equipmentId').value;
        const equipment = {
            name: document.getElementById('name').value,
            status: document.getElementById('status').value,
            warranty: document.getElementById('warranty').value,
            purchase_date: document.getElementById('purchase_date').value,
            cost: document.getElementById('cost').value
        };

        let method = 'POST';
        let url = 'api/equipment_api.php';

        if (equipmentId) {
            method = 'PUT';
            equipment.id = equipmentId;
        }

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(equipment)
            });

            const result = await response.json();
            console.log('Server response:', result);
            hideModal('equipmentModal');
        } catch (error) {
            console.error('Error parsing JSON response:', error);
            console.log('Server response text:', await response.text());
            alert("An error occurred. Please check the browser console for details.");
        }
        
        fetchEquipment();
    });

    tableBody.addEventListener('click', async (e) => {
        if (e.target.classList.contains('delete-btn')) {
            if (confirm('Are you sure you want to delete this item?')) {
                const id = e.target.getAttribute('data-id');
                await fetch(`api/equipment_api.php?id=${id}`, { method: 'DELETE' });
                fetchEquipment();
            }
        } else if (e.target.classList.contains('edit-btn')) {
            const id = e.target.getAttribute('data-id');
            const response = await fetch(`api/equipment_api.php?id=${id}`);
            const item = await response.json();

            document.getElementById('equipmentId').value = item.id;
            document.getElementById('name').value = item.name;
            document.getElementById('status').value = item.status;
            document.getElementById('warranty').value = item.warranty;
            document.getElementById('purchase_date').value = item.purchase_date;
            document.getElementById('cost').value = item.cost;
            showModal('equipmentModal');
        }
    });

    fetchEquipment();
});