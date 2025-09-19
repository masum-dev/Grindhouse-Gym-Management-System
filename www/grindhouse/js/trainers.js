document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('trainersTableBody');
    const form = document.getElementById('trainerForm');
    const addBtn = document.getElementById('addTrainerBtn');
    const modal = document.getElementById('trainerModal');

    async function fetchTrainers() {
        try {
            const response = await fetch('api/trainers_api.php');
            const trainers = await response.json();
            renderTrainers(trainers);
        } catch (error) {
            console.error('Error fetching trainers:', error);
        }
    }

    function renderTrainers(trainers) {
        tableBody.innerHTML = '';
        trainers.forEach(trainer => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${trainer.id}</td>
                <td>${trainer.name}</td>
                <td>${trainer.specialization}</td>
                <td>${trainer.experience}</td>
                <td>
                    <button class="btn btn-sm edit-btn" data-id="${trainer.id}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="${trainer.id}">Delete</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }

    function resetForm() {
        form.reset();
        document.getElementById('trainerId').value = '';
    }

    addBtn.addEventListener('click', () => {
        resetForm();
        showModal('trainerModal');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const trainerId = document.getElementById('trainerId').value;
        const trainer = {
            name: document.getElementById('name').value,
            contact: document.getElementById('contact').value,
            specialization: document.getElementById('specialization').value,
            experience: document.getElementById('experience').value,
            salary: document.getElementById('salary').value,
            certifications: document.getElementById('certifications').value
        };

        if (trainerId) {
            trainer.id = trainerId;
            await fetch('api/trainers_api.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(trainer)
            });
        } else {
            await fetch('api/trainers_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(trainer)
            });
        }
        hideModal('trainerModal');
        fetchTrainers();
    });

    tableBody.addEventListener('click', async (e) => {
        if (e.target.classList.contains('delete-btn')) {
            if (confirm('Are you sure you want to delete this trainer?')) {
                const id = e.target.getAttribute('data-id');
                await fetch(`api/trainers_api.php?id=${id}`, { method: 'DELETE' });
                fetchTrainers();
            }
        } else if (e.target.classList.contains('edit-btn')) {
            const id = e.target.getAttribute('data-id');
            const response = await fetch('api/trainers_api.php');
            const trainers = await response.json();
            const trainer = trainers.find(t => t.id == id);
            document.getElementById('trainerId').value = trainer.id;
            document.getElementById('name').value = trainer.name;
            document.getElementById('contact').value = trainer.contact;
            document.getElementById('specialization').value = trainer.specialization;
            document.getElementById('experience').value = trainer.experience;
            document.getElementById('salary').value = trainer.salary;
            document.getElementById('certifications').value = trainer.certifications;
            showModal('trainerModal');
        }
    });

    fetchTrainers();
});